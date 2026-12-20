<?php

namespace App\Http\Controllers;

use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'jenis' => 'nullable|in:transaksi,persediaan',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], [
            'dari.date' => 'Tanggal awal tidak valid.',
            'sampai.date' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Pemasaran hanya punya laporan penjualan miliknya sendiri.
        $jenis = $user->isPemilik() ? ($request->input('jenis') ?: 'transaksi') : 'transaksi';
        $dari = Carbon::parse($request->input('dari') ?: now()->startOfMonth())->toDateString();
        $sampai = Carbon::parse($request->input('sampai') ?: now())->toDateString();

        $data = [
            'jenis' => $jenis,
            'dari' => $dari,
            'sampai' => $sampai,
            'stokSaatIni' => StokTelur::saldo(),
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
            $baris = TransaksiPenjualan::milikUser($user)->with('pelanggan')
                ->whereBetween('tanggal', [$dari, $sampai])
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