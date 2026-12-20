@extends('layouts.app')

@section('title', auth()->user()->isPemilik() ? 'Laporan' : 'Laporan Penjualan')
@section('subtitle', auth()->user()->isPemilik() ? 'Riwayat transaksi dan persediaan' : 'Penjualan yang Anda catat')

@section('content')
@php
    use App\Support\Fmt;

    $pemilik = auth()->user()->isPemilik();
    $persediaan = $jenis === 'persediaan';
    $judulLaporan = $persediaan ? 'Riwayat Persediaan' : ($pemilik ? 'Riwayat Transaksi' : 'Laporan Penjualan');

    // Keterangan pergerakan stok: penjualan menampilkan nama pelanggan
    $keterangan = fn ($r) => $r->transaksi ? 'Penjualan ' . ($r->transaksi->pelanggan->nama ?? 'Umum') : $r->keterangan;
@endphp

{{-- Judul khusus cetak --}}
<div class="print-only" style="margin-bottom:16px">
    <h2 style="margin:0 0 4px">Telur Kampung - {{ $judulLaporan }}</h2>
    <p style="margin:0;color:#64748b">Periode {{ Fmt::tgl($dari) }} s.d. {{ Fmt::tgl($sampai) }}</p>
</div>

{{-- Filter --}}
<form method="get" action="{{ route('laporan.index') }}" class="card mb noprint">
    <div class="filter">
        @if ($pemilik)
            <div class="f">
                <label for="jenis">Jenis laporan</label>
                <select id="jenis" name="jenis">
                    <option value="transaksi" @selected(! $persediaan)>Riwayat transaksi</option>
                    <option value="persediaan" @selected($persediaan)>Riwayat persediaan</option>
                </select>
            </div>
        @endif
        <div class="f">
            <label for="dari">Dari</label>
            <input id="dari" type="date" name="dari" value="{{ $dari }}">
        </div>
        <div class="f">
            <label for="sampai">Sampai</label>
            <input id="sampai" type="date" name="sampai" value="{{ $sampai }}">
        </div>
        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" class="btn ghost only-d" onclick="window.print()">Cetak</button>
    </div>
    @error('dari')<div class="err-t">{{ $message }}</div>@enderror
    @error('sampai')<div class="err-t">{{ $message }}</div>@enderror
    @error('jenis')<div class="err-t">{{ $message }}</div>@enderror
</form>

{{-- Ringkasan (ponsel) --}}
<div class="only-m">
    <div class="stats">
        @if ($persediaan)
            <div class="card stat"><div><small>Total masuk</small><b>{{ Fmt::kg($totalMasuk) }}</b></div></div>
            <div class="card stat"><div><small>Total keluar</small><b>{{ Fmt::kg($totalKeluar) }}</b></div></div>
            <div class="card stat" style="grid-column:1/-1"><div><small>Sisa stok</small><b>{{ Fmt::kg($stokSaatIni) }}</b></div></div>
        @else
            <div class="card stat"><div><small>Total terjual</small><b>{{ Fmt::kg($totalKg) }}</b></div></div>
            <div class="card stat"><div><small>Total penjualan</small><b>{{ Fmt::rp($totalPenjualan) }}</b></div></div>
            @if ($pemilik)
                <div class="card stat" style="grid-column:1/-1"><div><small>Sisa stok</small><b>{{ Fmt::kg($stokSaatIni) }}</b></div></div>
            @endif
        @endif
    </div>
</div>

<div class="card">
    <h2>Hasil laporan</h2>

    {{-- Tabel (desktop & cetak) --}}
    <div class="tw only-d">
        @if ($persediaan)
            <table>
                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Jumlah (kg)</th><th>Keterangan</th><th>Stok akhir (kg)</th></tr></thead>
                <tbody>
                @forelse ($baris as $r)
                    <tr>
                        <td>{{ Fmt::tglPendek($r->tanggal) }}</td>
                        <td><span class="badge {{ $r->jenis }}">{{ $r->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}</span></td>
                        <td>{{ Fmt::angka($r->jumlah_kg) }}</td>
                        <td>{{ $keterangan($r) }}</td>
                        <td>{{ Fmt::angka($stokAkhir[$r->id] ?? 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Tidak ada data pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        @else
            <table>
                <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Kg</th><th>Total</th></tr></thead>
                <tbody>
                @forelse ($baris as $t)
                    <tr>
                        <td>{{ Fmt::tglPendek($t->tanggal) }}</td>
                        <td>@include('partials.nama', ['nama' => $t->pelanggan->nama ?? 'Umum'])</td>
                        <td>{{ Fmt::angka($t->jumlah_kg) }}</td>
                        <td>{{ Fmt::rp($t->total_harga) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        @endif
    </div>

    {{-- Daftar (ponsel) --}}
    <div class="only-m">
        @forelse ($baris as $r)
            @if ($persediaan)
                <div class="li">
                    <div><b>{{ $keterangan($r) }}</b><small>{{ Fmt::tgl($r->tanggal) }} · stok akhir {{ Fmt::angka($stokAkhir[$r->id] ?? 0) }} kg</small></div>
                    <span class="li-r"><span class="badge {{ $r->jenis }}">{{ $r->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}</span><strong>{{ Fmt::angka($r->jumlah_kg) }} kg</strong></span>
                </div>
            @else
                <div class="li">
                    <div><b>{{ $r->pelanggan->nama ?? 'Umum' }}</b><small>{{ Fmt::tgl($r->tanggal) }} · {{ Fmt::angka($r->jumlah_kg) }} kg</small></div>
                    <strong>{{ Fmt::rp($r->total_harga) }}</strong>
                </div>
            @endif
        @empty
            <div class="empty">Tidak ada data pada periode ini.</div>
        @endforelse
    </div>

    {{-- Ringkasan (desktop & cetak) --}}
    <div class="sum only-d">
        @if ($persediaan)
            <span><b>Total masuk:</b> {{ Fmt::kg($totalMasuk) }}</span>
            <span><b>Total keluar:</b> {{ Fmt::kg($totalKeluar) }}</span>
            <span><b>Sisa stok:</b> {{ Fmt::kg($stokSaatIni) }}</span>
        @else
            <span><b>Total terjual:</b> {{ Fmt::kg($totalKg) }}</span>
            <span><b>Total penjualan:</b> {{ Fmt::rp($totalPenjualan) }}</span>
            @if ($pemilik)<span><b>Sisa stok:</b> {{ Fmt::kg($stokSaatIni) }}</span>@endif
        @endif
    </div>
</div>

<button type="button" class="btn ghost full only-m noprint" style="margin-top:16px" onclick="window.print()">Cetak</button>
@endsection