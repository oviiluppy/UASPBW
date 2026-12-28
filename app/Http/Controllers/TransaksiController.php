<?php

namespace App\Http\Controllers;

use App\Models\HargaTelur;
use App\Models\Pelanggan;
use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;
use App\Support\Fmt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public const PELANGGAN_UMUM = 'Pelanggan Umum (tanpa nama)';

    /**
     * Satu halaman untuk form + riwayat (sama seperti Pelanggan).
     * ?ubah=ID => form terisi transaksi itu
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'bulan' => 'nullable|date_format:Y-m',
            'semua_bulan' => 'nullable|boolean',
        ], [
            'bulan.date_format' => 'Pilih bulan yang valid.',
        ]);

        $bulan = $request->boolean('semua_bulan')
            ? null
            : ($data['bulan'] ?? now()->format('Y-m'));

        $edit = null;
        if ($request->filled('ubah')) {
            $edit = TransaksiPenjualan::findOrFail($request->input('ubah'));
            $this->izinkan($request, $edit);
        }

        // Harga + tanggal mulai berlaku, dipakai JavaScript untuk menghitung harga otomatis.
        $hargaJs = HargaTelur::orderBy('berlaku_mulai')->orderBy('id')->get()
            ->map(fn ($h) => ['mulai' => $h->berlaku_mulai->toDateString(), 'harga' => (float) $h->harga_per_kg])
            ->values();

        $transaksi = TransaksiPenjualan::milikUser($request->user())
            ->with(['pelanggan', 'diubahOleh']);

        if ($bulan) {
            $transaksi->whereYear('tanggal', substr($bulan, 0, 4))
                ->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        return view('transaksi.index', [
            'transaksi' => $transaksi->orderByDesc('tanggal')->orderByDesc('id')->get(),
            'pelanggan' => Pelanggan::aktif()->orderBy('nama')->get(),
            'edit' => $edit,
            'hargaJs' => $hargaJs,
            'bulan' => $bulan,
        ]);
    }

    // Route resource bawaan tetap ada, tetapi diarahkan ke halaman utama.
    public function show(Request $request, TransaksiPenjualan $transaksi)
    {
        $this->izinkan($request, $transaksi);

        return redirect()->route('transaksi.index');
    }

    public function edit(Request $request, TransaksiPenjualan $transaksi)
    {
        $this->izinkan($request, $transaksi);

        return redirect()->route('transaksi.index', ['ubah' => $transaksi->id]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'pelanggan_nama' => 'required|string|max:100',
            'jumlah_kg' => 'required|numeric|min:0.01|max:99999',
        ], $this->pesan());

        $harga = HargaTelur::berlaku($data['tanggal']);
        if (! $harga) {
            return back()->withInput()->withErrors(['pesan' => 'Belum ada harga telur yang berlaku pada tanggal itu. Atur harga dulu.']);
        }

        $saldo = StokTelur::saldo($data['tanggal']);
        if ($saldo < (float) $data['jumlah_kg']) {
            return back()->withInput()->withErrors(['pesan' => 'Stok tidak cukup. Stok tersedia: '.Fmt::kg($saldo).'.']);
        }

        $tanggal = Carbon::parse($data['tanggal']);

        // Pelanggan baru dibuat di dalam transaksi database, jadi tidak tersimpan kalau ada langkah yang gagal.
        [$transaksi, $baru] = DB::transaction(function () use ($data, $harga, $tanggal, $request) {
            [$pelangganId, $baru] = $this->pelangganDari($data['pelanggan_nama'] ?? null, $request->user()->id);
            $kg = (float) $data['jumlah_kg'];

            $t = TransaksiPenjualan::create([
                'kode_transaksi' => $this->buatKode($tanggal),
                'tanggal' => $tanggal,
                'pelanggan_id' => $pelangganId,
                'harga_telur_id' => $harga->id,
                'user_id' => $request->user()->id,
                'jumlah_kg' => $kg,
                'harga_per_kg' => $harga->harga_per_kg,
                'total_harga' => round($kg * (float) $harga->harga_per_kg, 2),
            ]);

            StokTelur::create([
                'tanggal' => $tanggal,
                'jenis' => 'keluar',
                'jumlah_kg' => $kg,
                'transaksi_id' => $t->id,
                'keterangan' => 'Penjualan '.$t->kode_transaksi,
            ]);

            return [$t, $baru];
        });

        $pesan = 'Transaksi '.$transaksi->kode_transaksi.' tersimpan. Total '.Fmt::rp($transaksi->total_harga).'.';
        if ($baru) {
            $pesan .= ' Pelanggan baru "'.$transaksi->pelanggan->nama.'" ditambahkan.';
        }

        return redirect()->route('transaksi.index')->with('ok', $pesan);
    }

    /** Pegawai hanya boleh mengubah pelanggan; jumlah kg hanya dapat diubah pemilik. */
    public function update(Request $request, TransaksiPenjualan $transaksi)
    {
        $this->izinkan($request, $transaksi);

        $aturan = [
            'pelanggan_nama' => 'required|string|max:100',
        ];
        if ($request->user()->isPemilik()) {
            $aturan['jumlah_kg'] = 'required|numeric|min:0.01|max:99999';
        }
        $data = $request->validate($aturan, $this->pesan());

        $kgBaru = $request->user()->isPemilik()
            ? (float) $data['jumlah_kg']
            : (float) $transaksi->jumlah_kg;
        $tersedia = StokTelur::saldo($transaksi->tanggal->toDateString()) + (float) $transaksi->jumlah_kg;

        if ($kgBaru > $tersedia) {
            return back()->withInput()->withErrors(['pesan' => 'Stok tidak cukup. Maksimal untuk transaksi ini: '.Fmt::kg($tersedia).'.']);
        }

        $baru = DB::transaction(function () use ($request, $transaksi, $data, $kgBaru) {
            [$pelangganId, $baru] = $this->pelangganDari($data['pelanggan_nama'] ?? null, $request->user()->id);

            $transaksi->update([
                'pelanggan_id' => $pelangganId,
                'jumlah_kg' => $kgBaru,
                'total_harga' => round($kgBaru * (float) $transaksi->harga_per_kg, 2),
                'diubah_oleh_id' => $request->user()->id,
            ]);

            StokTelur::updateOrCreate(
                ['transaksi_id' => $transaksi->id],
                [
                    'tanggal' => $transaksi->tanggal,
                    'jenis' => 'keluar',
                    'jumlah_kg' => $kgBaru,
                    'keterangan' => 'Penjualan '.$transaksi->kode_transaksi,
                ]
            );

            return $baru;
        });

        $pesan = 'Transaksi '.$transaksi->kode_transaksi.' diperbarui.';
        if ($baru) {
            $pesan .= ' Pelanggan baru "'.$transaksi->fresh()->pelanggan->nama.'" ditambahkan.';
        }

        return redirect()->route('transaksi.index')->with('ok', $pesan);
    }

    /**
     * Ambil pelanggan dari nama yang diketik (huruf besar/kecil tidak dibedakan).
     * Kalau belum ada, dibuat baru hanya dengan nama. Nama kosong = penjualan umum.
     * Mengembalikan [id pelanggan atau null, apakah baru dibuat].
     */
    private function pelangganDari(?string $nama, int $userId): array
    {
        $nama = trim(preg_replace('/\s+/', ' ', (string) $nama));
        if ($nama === '' || mb_strtolower($nama) === mb_strtolower(self::PELANGGAN_UMUM)) {
            return [null, false];
        }

        $ada = Pelanggan::whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])->orderBy('id')->first();
        if ($ada) {
            if (! $ada->aktif) {
                throw ValidationException::withMessages([
                    'pelanggan_nama' => 'Pelanggan ini sudah diarsipkan. Minta pemilik mengaktifkannya kembali jika ingin digunakan.',
                ]);
            }

            return [$ada->id, false];
        }

        return [Pelanggan::create(['nama' => $nama, 'user_id' => $userId])->id, true];
    }

    /** Pemilik boleh semua; pemasaran hanya transaksi miliknya. */
    private function izinkan(Request $request, TransaksiPenjualan $transaksi): void
    {
        abort_unless(
            $request->user()->isPemilik() || $transaksi->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke transaksi ini.'
        );
    }

    /** Format kode sama dengan seeder: TRX-20261218-0001 */
    private function buatKode(Carbon $tanggal): string
    {
        $awal = 'TRX-'.$tanggal->format('Ymd').'-';
        $terakhir = TransaksiPenjualan::where('kode_transaksi', 'like', $awal.'%')->max('kode_transaksi');
        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $awal.str_pad($urut, 4, '0', STR_PAD_LEFT);
    }

    private function pesan(): array
    {
        return [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'pelanggan_nama.required' => 'Nama pelanggan wajib diisi. Ketik nama baru atau pilih dari daftar.',
            'jumlah_kg.required' => 'Jumlah (kg) wajib diisi.',
            'jumlah_kg.numeric' => 'Jumlah harus berupa angka.',
            'jumlah_kg.min' => 'Jumlah minimal 0,01 kg.',
        ];
    }
}
