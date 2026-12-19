@extends('layouts.app')

@section('title', 'Teks Promosi')
@section('subtitle', auth()->user()->isPemilik() ? 'Susun teks promosi otomatis' : 'Susun teks promosi siap salin untuk Story WhatsApp')

@section('content')
@php
    use App\Support\Fmt;

    // Teks promosi hanya bisa disusun kalau ada stok dan ada harga yang berlaku.
    $stokKosong = $stok <= 0;
    $belumAdaHarga = ! $harga;
    $bisaSusun = ! $stokKosong && ! $belumAdaHarga;
@endphp

@if ($stokKosong)
    <div class="alert err" role="alert">Stok telur kosong (0 kg), teks promosi tidak dapat disusun.</div>
@elseif ($belumAdaHarga)
    <div class="alert err" role="alert">Belum ada harga telur yang berlaku. Minta pemilik mengatur harga dulu.</div>
@endif

<div class="cols">
    {{-- Form susun teks --}}
    <div class="card">
        <h2>Susun teks promosi</h2>
        <form method="post" action="{{ route('promosi.store') }}">
            @csrf
            <div class="f">
                <label for="stok">Stok tersedia</label>
                <input id="stok" type="text" value="{{ Fmt::kg(max($stok, 0)) }}" readonly tabindex="-1">
            </div>
            <div class="f">
                <label for="harga">Harga berlaku</label>
                <input id="harga" type="text" value="{{ $harga ? Fmt::rp($harga->harga_per_kg) . ' / kg' : '-' }}" readonly tabindex="-1">
            </div>
            <div class="f">
                <label for="tambahan">Keterangan tambahan (opsional)</label>
                <input id="tambahan" type="text" name="tambahan" value="{{ old('tambahan') }}" maxlength="300" placeholder="Contoh: Bisa antar area Subang Kota">
                @error('tambahan')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn full" @disabled(! $bisaSusun)>Susun Teks Promosi</button>
        </form>
    </div>

    {{-- Riwayat teks promosi --}}
    <div class="card">
        <h2>Riwayat teks promosi</h2>

        @forelse ($riwayat as $r)
            <div class="rp">
                <div class="meta">
                    <span>{{ Fmt::tgl($r->tanggal) }} · Stok {{ Fmt::kg($r->stok_kg) }} · {{ Fmt::rp($r->harga_per_kg) }}/kg</span>
                    @if ($loop->first && $riwayat->currentPage() === 1)<span class="badge baru">Terbaru</span>@endif
                </div>
                <div class="promo" id="teks-{{ $r->id }}">{{ $r->teks_promosi }}</div>
                <button type="button" class="btn salin" data-target="teks-{{ $r->id }}">Salin Teks Story WA</button>
            </div>
        @empty
            <div class="empty">Belum ada teks promosi. Isi keterangan tambahan (jika perlu), lalu klik "Susun Teks Promosi".</div>
        @endforelse

        {{ $riwayat->links() }}
    </div>
</div>

<script>
(function () {
    // Salin teks promosi ke clipboard (dengan cadangan untuk browser/alamat non-HTTPS).
    function salin(teks) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(teks);
        }
        return new Promise(function (ok, gagal) {
            var t = document.createElement('textarea');
            t.value = teks;
            t.style.position = 'fixed';
            t.style.opacity = '0';
            document.body.appendChild(t);
            t.select();
            try { document.execCommand('copy') ? ok() : gagal(); } catch (e) { gagal(e); }
            document.body.removeChild(t);
        });
    }

    document.querySelectorAll('.salin').forEach(function (tombol) {
        var asli = tombol.textContent;
        tombol.addEventListener('click', function () {
            var teks = document.getElementById(tombol.dataset.target).textContent.trim();
            salin(teks).then(function () {
                tombol.textContent = 'Tersalin ✓';
            }).catch(function () {
                tombol.textContent = 'Gagal menyalin, salin manual';
            }).finally(function () {
                setTimeout(function () { tombol.textContent = asli; }, 2000);
            });
        });
    });
})();
</script>
@endsection