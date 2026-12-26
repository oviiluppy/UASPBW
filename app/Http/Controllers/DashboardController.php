<?php

namespace App\Http\Controllers;

use App\Models\HargaTelur;
use App\Models\PengaturanAplikasi;
use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Pemilik melihat semua transaksi; pemasaran hanya yang ia catat sendiri.
        $trx = fn () => TransaksiPenjualan::milikUser($user);

        $penjualanHarian = $trx()
            ->selectRaw('tanggal, SUM(jumlah_kg) as jumlah_kg, SUM(total_harga) as total_harga')
            ->whereBetween('tanggal', [today()->subDays(6), today()])
            ->groupBy('tanggal')
            ->get()
            ->keyBy(fn ($penjualan) => $penjualan->tanggal->toDateString());

        $grafik = collect(range(6, 0))->map(function ($i) use ($penjualanHarian) {
            $d = today()->subDays($i);
            $penjualan = $penjualanHarian->get($d->toDateString());

            return [
                'label' => \App\Support\Fmt::hari($d),
                'jumlahKg' => (float) ($penjualan->jumlah_kg ?? 0),
                'total' => (float) ($penjualan->total_harga ?? 0),
                'hariIni' => $i === 0,
            ];
        });

        $jam = now()->hour;
        $stok = StokTelur::saldo();
        $batasMinimumStok = (float) (PengaturanAplikasi::where('kunci', 'batas_minimum_stok')->value('nilai') ?? 20);
        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('dashboard', [
            'sapaan' => $sapaan,
            'stok' => $stok,
            'batasMinimumStok' => $batasMinimumStok,
            'stokMenipis' => $stok <= $batasMinimumStok,
            'harga' => HargaTelur::berlaku(),
            'bulan' => now()->translatedFormat('F Y'),
            'penjualanBulan' => (float) $trx()->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)->sum('total_harga'),
            'transaksiHariIni' => $trx()->whereDate('tanggal', today())->count(),
            'terbaru' => $trx()->with('pelanggan')->orderByDesc('tanggal')->orderByDesc('id')->take(5)->get(),
            'grafik' => $grafik,
            'maks' => max(1, $grafik->max('jumlahKg')),
        ]);
    }
}