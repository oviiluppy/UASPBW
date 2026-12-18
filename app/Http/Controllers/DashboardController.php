<?php

namespace App\Http\Controllers;

use App\Models\HargaTelur;
use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Pemilik melihat semua transaksi; pemasaran hanya yang ia catat sendiri.
        $trx = fn () => TransaksiPenjualan::milikUser($user);

        $grafik = collect(range(6, 0))->map(function ($i) use ($trx) {
            $d = today()->subDays($i);
            return [
                'label' => \App\Support\Fmt::hari($d),
                'total' => (float) $trx()->whereDate('tanggal', $d)->sum('total_harga'),
                'hariIni' => $i === 0,
            ];
        });

        $jam = now()->hour;
        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('dashboard', [
            'sapaan' => $sapaan,
            'stok' => StokTelur::saldo(),
            'harga' => HargaTelur::berlaku(),
            'bulan' => now()->translatedFormat('F Y'),
            'penjualanBulan' => (float) $trx()->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)->sum('total_harga'),
            'transaksiHariIni' => $trx()->whereDate('tanggal', today())->count(),
            'terbaru' => $trx()->with('pelanggan')->orderByDesc('tanggal')->orderByDesc('id')->take(5)->get(),
            'grafik' => $grafik,
            'maks' => max(1, $grafik->max('total')),
        ]);
    }
}