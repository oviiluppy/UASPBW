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
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $dari = Carbon::parse($request->input('dari', now()->startOfMonth()))->toDateString();
        $sampai = Carbon::parse($request->input('sampai', now()))->toDateString();

        $dasar = fn () => TransaksiPenjualan::whereBetween('tanggal', [$dari, $sampai]);

        $totalPenjualan = (float) $dasar()->sum('total_harga');
        $jumlahTransaksi = $dasar()->count();
        $totalKg = (float) $dasar()->sum('jumlah_kg');

        $perHari = $dasar()
            ->selectRaw('tanggal, COUNT(*) as jumlah, SUM(jumlah_kg) as kg, SUM(total_harga) as total')
            ->groupBy('tanggal')->orderBy('tanggal')->get();

        $perPelanggan = $dasar()
            ->leftJoin('pelanggan', 'pelanggan.id', '=', 'transaksi_penjualan.pelanggan_id')
            ->selectRaw('pelanggan.nama as nama, COUNT(*) as jumlah, SUM(transaksi_penjualan.jumlah_kg) as kg, SUM(transaksi_penjualan.total_harga) as total')
            ->groupBy('transaksi_penjualan.pelanggan_id', 'pelanggan.nama')
            ->orderByDesc('total')->get();

        $perPetugas = $dasar()
            ->leftJoin('users', 'users.id', '=', 'transaksi_penjualan.user_id')
            ->selectRaw('users.name as nama, COUNT(*) as jumlah, SUM(transaksi_penjualan.jumlah_kg) as kg, SUM(transaksi_penjualan.total_harga) as total')
            ->groupBy('transaksi_penjualan.user_id', 'users.name')
            ->orderByDesc('total')->get();

        $stokPeriode = fn ($jenis) => (float) StokTelur::where('jenis', $jenis)
            ->whereBetween('tanggal', [$dari, $sampai])->sum('jumlah_kg');

        return view('laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'totalPenjualan' => $totalPenjualan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'totalKg' => $totalKg,
            'rataRata' => $jumlahTransaksi ? $totalPenjualan / $jumlahTransaksi : 0,
            'perHari' => $perHari,
            'perPelanggan' => $perPelanggan,
            'perPetugas' => $perPetugas,
            'stokMasuk' => $stokPeriode('masuk'),
            'stokKeluar' => $stokPeriode('keluar'),
            'stokSaatIni' => StokTelur::saldo(),
        ]);
    }
}