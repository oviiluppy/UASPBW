@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', auth()->user()->isPemilik() ? 'Ringkasan usaha hari ini' : 'Ringkasan stok, harga, dan penjualan Anda')

@section('content')
@php
    use App\Support\Fmt;
    $pemilik = auth()->user()->isPemilik();
    $ket = $pemilik ? 'transaksi tercatat' : 'yang Anda catat';
@endphp

{{-- Banner sambutan --}}
<div class="hero">
    <div>
        <h2>{{ $sapaan }}, {{ auth()->user()->name }}</h2>
        @if ($pemilik)
            <p>Stok hari ini {{ Fmt::kg($stok) }}<span class="only-d"> dan {{ $transaksiHariIni }} transaksi sudah tercatat.</span></p>
            <div class="btns">
                <a class="btn" href="{{ route('persediaan.index') }}">Catat telur masuk</a>
                <a class="btn ghost" href="{{ route('transaksi.index') }}">Transaksi baru</a>
            </div>
        @else
            <p>
                <span class="only-d">Stok tersedia {{ Fmt::kg($stok) }} dengan harga {{ $harga ? Fmt::rp($harga->harga_per_kg) : '-' }} per kg.</span>
                <span class="only-m">Stok {{ Fmt::kg($stok) }} · {{ $harga ? Fmt::rp($harga->harga_per_kg) . '/kg' : '-' }}</span>
            </p>
            <div class="btns">
                <a class="btn" href="{{ route('promosi.index') }}">Susun Teks Promosi</a>
                <a class="btn ghost" href="{{ route('transaksi.index') }}">Catat penjualan</a>
            </div>
        @endif
    </div>
    <img src="{{ asset('images/ayam.svg') }}" alt="">
</div>

{{-- Kartu ringkasan --}}
<div class="stats">
    <div class="card stat">
        <div><small>Stok telur</small><b>{{ Fmt::kg($stok) }}</b><span>Diperbarui hari ini</span></div>
        <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/></svg></div>
    </div>
    <div class="card stat">
        <div><small>Harga berlaku</small><b>{{ $harga ? Fmt::rp($harga->harga_per_kg) : '-' }}</b><span>per kilogram</span></div>
        <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V3h9l9 9-9 9z"/><circle cx="7.5" cy="7.5" r="1.2"/></svg></div>
    </div>
    <div class="card stat">
        <div><small>Penjualan bulan ini</small><b>{{ Fmt::rp($penjualanBulan) }}</b><span>{{ $pemilik ? $bulan : 'yang Anda catat' }}</span></div>
        <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/></svg></div>
    </div>
    <div class="card stat">
        <div><small>Transaksi hari ini</small><b>{{ $transaksiHariIni }}</b><span>{{ $ket }}</span></div>
        <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h3l2 11h10l2-8H7"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg></div>
    </div>
</div>

@php
    // Isi "Transaksi terbaru" dipakai di dua tempat (pemilik: di samping grafik, pemasaran: sendiri)
    $judulTerbaru = $pemilik ? 'Transaksi terbaru' : 'Transaksi terbaru yang Anda catat';
@endphp

@if ($pemilik)
<div class="cols dash">
    <div class="card">
        <h2>Penjualan 7 hari terakhir</h2>
        <div class="chart">
            @foreach ($grafik as $g)
                @php $tinggi = max(6, round($g['total'] / $maks * 170)); @endphp
                <div title="{{ Fmt::rp($g['total']) }}">
                    <i @class(['now' => $g['hariIni']]) @style(['height: ' . $tinggi . 'px'])></i>
                    <span>{{ $g['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2>{{ $judulTerbaru }}</h2>
        @include('partials.transaksi-terbaru')
    </div>
</div>
@else
<div class="card">
    <h2>{{ $judulTerbaru }}</h2>
    @include('partials.transaksi-terbaru')
</div>
@endif
@endsection