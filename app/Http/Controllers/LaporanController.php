<?php

namespace App\Http\Controllers;

use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $rules = [
            'jenis' => 'nullable|in:transaksi,persediaan',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'orientasi' => 'nullable|in:potret,lanskap',
        ];
        if ($user->isPemilik()) {
            $rules['pengguna'] = 'nullable|integer|exists:users,id';
        }

        $request->validate($rules, [
            'dari.date' => 'Tanggal awal tidak valid.',
            'sampai.date' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'pengguna.exists' => 'Pengguna yang dipilih tidak ditemukan.',
            'orientasi.in' => 'Pilih orientasi kertas yang valid.',
        ]);

        // Pemasaran hanya punya laporan penjualan miliknya sendiri.
        $jenis = $user->isPemilik() ? ($request->input('jenis') ?: 'transaksi') : 'transaksi';
        $dari = Carbon::parse($request->input('dari') ?: now()->startOfMonth())->toDateString();
        $sampai = Carbon::parse($request->input('sampai') ?: now())->toDateString();
        $penggunaTerpilih = $user->isPemilik() && $jenis === 'transaksi'
            ? $request->input('pengguna')
            : null;

        $data = [
            'jenis' => $jenis,
            'dari' => $dari,
            'sampai' => $sampai,
            'orientasiCetak' => $request->input('orientasi', 'potret'),
            'stokSaatIni' => StokTelur::saldo(),
            'penggunaTerpilih' => $penggunaTerpilih,
            'daftarPengguna' => $user->isPemilik() && $jenis === 'transaksi'
                ? User::orderBy('name')->get(['id', 'name', 'role'])
                : collect(),
        ];

        if ($jenis === 'persediaan') {
            // Stok akhir setelah tiap pergerakan dihitung dari seluruh riwayat, bukan hanya periode ini.
            $saldo = 0.0;
            $stokAkhir = [];
            foreach (StokTelur::orderBy('tanggal')->orderBy('id')->get(['id', 'jenis', 'jumlah_kg']) as $s) {
                $saldo += $s->jenis === 'masuk' ? (float) $s->jumlah_kg : -(float) $s->jumlah_kg;
                $stokAkhir[$s->id] = round($saldo, 2);
            }

            $baris = StokTelur::with('transaksi.pelanggan')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderByDesc('tanggal')->orderByDesc('id')->get();

            $data += [
                'baris' => $baris,
                'stokAkhir' => $stokAkhir,
                'totalMasuk' => (float) $baris->where('jenis', 'masuk')->sum('jumlah_kg'),
                'totalKeluar' => (float) $baris->where('jenis', 'keluar')->sum('jumlah_kg'),
            ];
        } else {
            $query = TransaksiPenjualan::milikUser($user)->with(['pelanggan', 'user'])
                ->whereBetween('tanggal', [$dari, $sampai]);
            if ($penggunaTerpilih) {
                $query->where('user_id', $penggunaTerpilih);
            }
            $baris = $query
                ->orderByDesc('tanggal')->orderByDesc('id')->get();

            $data += [
                'baris' => $baris,
                'totalKg' => (float) $baris->sum('jumlah_kg'),
                'totalPenjualan' => (float) $baris->sum('total_harga'),
            ];
        }

        return view('laporan.index', $data);
    }
}