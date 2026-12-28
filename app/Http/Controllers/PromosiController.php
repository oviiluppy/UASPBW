<?php

namespace App\Http\Controllers;

use App\Models\HargaTelur;
use App\Models\Pelanggan;
use App\Models\PengaturanAplikasi;
use App\Models\Promosi;
use App\Models\StokTelur;
use App\Support\Fmt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromosiController extends Controller
{
    public function index()
    {
        return view('promosi.index', [
            'stok' => StokTelur::saldo(),
            'harga' => HargaTelur::berlaku(),
            'riwayat' => Promosi::orderByDesc('tanggal')->orderByDesc('id')->paginate(5),
            'fotoPromosi' => PengaturanAplikasi::where('kunci', 'foto_promosi')->value('nilai'),
            'pelanggan' => Pelanggan::aktif()
                ->whereNotNull('no_telepon')
                ->where('no_telepon', '!=', '')
                ->orderBy('nama')
                ->get(['id', 'nama', 'no_telepon']),
        ]);
    }

    public function simpanFoto(Request $request)
    {
        abort_unless($request->user()->isPemilik(), 403);

        $data = $request->validate([
            'foto_promosi' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto_promosi.required' => 'Pilih foto telur yang akan digunakan.',
            'foto_promosi.image' => 'File harus berupa gambar.',
            'foto_promosi.mimes' => 'Format gambar yang diperbolehkan: JPG, PNG, atau WebP.',
            'foto_promosi.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $lama = PengaturanAplikasi::where('kunci', 'foto_promosi')->value('nilai');
        $baru = $request->file('foto_promosi')->storePublicly('foto-promosi', 'public');

        if (! $baru) {
            return back()->withErrors(['foto_promosi' => 'Foto promosi gagal disimpan.']);
        }

        PengaturanAplikasi::updateOrCreate(
            ['kunci' => 'foto_promosi'],
            ['nilai' => $baru]
        );

        if ($lama && $lama !== $baru) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('promosi.index')->with('ok', 'Foto promosi berhasil diperbarui.');
    }

    public function hapusFoto(Request $request)
    {
        abort_unless($request->user()->isPemilik(), 403);

        $lama = PengaturanAplikasi::where('kunci', 'foto_promosi')->value('nilai');
        PengaturanAplikasi::where('kunci', 'foto_promosi')->delete();

        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('promosi.index')->with('ok', 'Foto promosi dikembalikan ke ilustrasi telur bawaan.');
    }

    public function destroy(Request $request, Promosi $promosi)
    {
        abort_unless($request->user()->isPemilik(), 403);

        $promosi->delete();

        return redirect()->route('promosi.index')->with('ok', 'Riwayat promosi berhasil dihapus.');
    }

    public function hapusSemuaRiwayat(Request $request)
    {
        abort_unless($request->user()->isPemilik(), 403);

        Promosi::query()->delete();

        return redirect()->route('promosi.index')->with('ok', 'Semua riwayat promosi berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tambahan' => 'nullable|string|max:300',
        ], [
            'tambahan.max' => 'Keterangan tambahan maksimal 300 karakter.',
        ]);

        $harga = HargaTelur::berlaku();
        if (! $harga) {
            return back()->withErrors(['pesan' => 'Belum ada harga telur yang berlaku. Minta pemilik mengatur harga dulu.']);
        }

        $stok = StokTelur::saldo();
        if ($stok <= 0) {
            return back()->withErrors(['pesan' => 'Stok telur kosong (0 kg), teks promosi tidak dapat disusun.']);
        }

        // Teks siap salin untuk Story WhatsApp (format sesuai desain).
        $baris = [
            'TELUR AYAM KAMPUNG ASLI FRESH!',
            '',
            'Baru dipanen langsung dari peternakan kami di Subang.',
            '✅ Stok tersedia: ' . Fmt::kg($stok),
            '💰 Harga: ' . Fmt::rp($harga->harga_per_kg) . ' / kg',
        ];

        $tambahan = trim((string) ($data['tambahan'] ?? ''));
        if ($tambahan !== '') {
            $baris[] = '🚚 ' . $tambahan;
        }

        $baris[] = '';
        $baris[] = 'Bisa beli eceran maupun partai besar. Yuk pesan sekarang sebelum kehabisan! Hubungi kami via telepon/WA.';

        Promosi::create([
            'tanggal' => today(),
            'harga_telur_id' => $harga->id,
            'stok_kg' => $stok,
            'harga_per_kg' => $harga->harga_per_kg,
            'teks_promosi' => implode("\n", $baris),
        ]);

        return redirect()->route('promosi.index')->with('ok', 'Teks promosi berhasil disusun.');
    }
}