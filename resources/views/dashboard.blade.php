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

@if ($stokMenipis)
    <div class="stock-warning{{ $stok <= 0 ? ' is-empty' : '' }}" role="status" aria-live="polite">
        <span class="stock-warning-icon" aria-hidden="true">{{ $stok <= 0 ? '!' : '⚠' }}</span>
        <div class="stock-warning-copy">
            <strong>{{ $stok <= 0 ? 'Stok habis' : 'Stok menipis' }}</strong>
            <p>
                @if ($stok <= 0)
                    Stok saat ini 0 kg. {{ $pemilik ? 'Catat telur masuk sebelum mencatat penjualan.' : 'Silakan hubungi pemilik usaha.' }}
                @else
                    Tersisa {{ Fmt::kg($stok) }}. Batas minimum {{ Fmt::kg($batasMinimumStok) }}.
                @endif
            </p>
        </div>
        @if ($pemilik)
            <a class="btn sm" href="{{ route('persediaan.index') }}">Catat telur masuk</a>
        @endif
    </div>
@endif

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
    <div class="card sales-chart-card">
        <div class="sales-chart-heading">
            <div>
                <h2>Penjualan 7 hari terakhir</h2>
                <p>Tren transaksi mingguan ({{ $grafik->first()['label'] }} – {{ $grafik->last()['label'] }})</p>
            </div>
            <span class="sales-chart-today">{{ $grafik->last()['label'] }}: {{ Fmt::kg($grafik->last()['jumlahKg']) }}</span>
        </div>
        <div class="chart">
            @foreach ($grafik as $i => $g)
                @php $tinggi = max(6, round($g['jumlahKg'] / $maks * 150)); @endphp
                <button
                    class="chart-day{{ $g['hariIni'] ? ' now' : '' }}"
                    type="button"
                    aria-label="{{ $g['label'] }}: {{ Fmt::kg($g['jumlahKg']) }}, total penjualan {{ Fmt::rp($g['total']) }}"
                    aria-describedby="chart-detail-{{ $i }}"
                    aria-expanded="false"
                >
                    <span class="chart-amount">{{ Fmt::kg($g['jumlahKg']) }}</span>
                    <i @style(['height: ' . $tinggi . 'px'])></i>
                    <span class="chart-label">{{ $g['label'] }}</span>
                    <span class="chart-tooltip" id="chart-detail-{{ $i }}" role="tooltip">
                        <b>{{ $g['label'] }}</b>
                        <span>Total penjualan <strong>{{ Fmt::rp($g['total']) }}</strong></span>
                        <span>Jumlah <strong>{{ Fmt::kg($g['jumlahKg']) }}</strong></span>
                    </span>
                </button>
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

@if ($pemilik)
<script>
(function () {
    var chart = document.querySelector('.sales-chart-card');
    if (!chart) return;

    chart.addEventListener('click', function (event) {
        var day = event.target.closest('.chart-day');
        chart.querySelectorAll('.chart-day.is-open').forEach(function (item) {
            if (item !== day) {
                item.classList.remove('is-open');
                item.setAttribute('aria-expanded', 'false');
            }
        });
        if (day) {
            var open = day.classList.toggle('is-open');
            day.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    });

    document.addEventListener('click', function (event) {
        if (!chart.contains(event.target)) {
            chart.querySelectorAll('.chart-day.is-open').forEach(function (day) {
                day.classList.remove('is-open');
                day.setAttribute('aria-expanded', 'false');
            });
        }
    });

    chart.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            chart.querySelectorAll('.chart-day.is-open').forEach(function (day) {
                day.classList.remove('is-open');
                day.setAttribute('aria-expanded', 'false');
            });
        }
    });
})();
</script>
@endif