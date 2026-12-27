@extends('layouts.app')

@section('title', 'Pengaturan Harga')
@section('subtitle', 'Atur harga jual per kilogram')

@section('content')
@php
    use App\Support\Fmt;
    $hariIni = now()->toDateString();

    // Status tiap baris riwayat: harga yang sedang berlaku, atau terjadwal (tanggal mulai belum tiba).
    $status = function ($r) use ($berlaku, $hariIni) {
        if ($berlaku && $r->id === $berlaku->id) return ['berlaku', 'Berlaku'];
        if ($r->berlaku_mulai->toDateString() > $hariIni) return ['jadwal', 'Terjadwal'];
        return null;
    };
@endphp

<div class="cols">
    {{-- Form ubah harga --}}
    <div class="card">
        <h2>Ubah harga jual</h2>
        <form id="formHarga" method="post" action="{{ route('harga.store') }}" data-harga="{{ (int) ($berlaku->harga_per_kg ?? 0) }}">
            @csrf
            <div class="f">
                <label for="harga">Harga baru (Rp / kg)</label>
                <input id="harga" type="text" name="harga_per_kg" value="{{ old('harga_per_kg') }}" inputmode="numeric" autocomplete="off" placeholder="{{ $berlaku ? 'Sekarang ' . number_format($berlaku->harga_per_kg, 0, ',', '.') : 'Contoh: 25.000' }}" required>
                <small id="info"></small>
                @error('harga_per_kg')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="mulai">Berlaku mulai</label>
                <input id="mulai" type="date" name="berlaku_mulai" value="{{ old('berlaku_mulai', $hariIni) }}" min="{{ $hariIni }}" required>
                @error('berlaku_mulai')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="alasan">Alasan perubahan</label>
                <input id="alasan" type="text" name="keterangan" value="{{ old('keterangan') }}" maxlength="255" placeholder="Contoh: Harga pakan naik">
                @error('keterangan')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn full">Simpan harga</button>
        </form>
    </div>

    {{-- Riwayat perubahan harga --}}
    <div class="card">
        <h2>Riwayat perubahan harga</h2>

        {{-- Tabel (desktop) --}}
        <div class="tw only-d">
            <table>
                <thead>
                    <tr><th>Berlaku mulai</th><th>Harga (Rp / kg)</th><th>Alasan</th><th>Status</th></tr>
                </thead>
                <tbody>
                @forelse ($riwayat as $r)
                    @php $st = $status($r); @endphp
                    <tr>
                        <td>{{ Fmt::tglPendek($r->berlaku_mulai) }}</td>
                        <td>{{ number_format($r->harga_per_kg, 0, ',', '.') }}</td>
                        <td>{{ $r->keterangan ?: '-' }}</td>
                        <td>@if ($st)<span class="badge {{ $st[0] }}">{{ $st[1] }}</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada data harga.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar (ponsel) --}}
        <div class="only-m">
            @forelse ($riwayat as $r)
                @php $st = $status($r); @endphp
                <div class="li">
                    <div>
                        <b>{{ Fmt::rp($r->harga_per_kg) }} / kg</b>
                        <small>{{ Fmt::tgl($r->berlaku_mulai) }} · {{ $r->keterangan ?: '-' }}</small>
                    </div>
                    @if ($st)<span class="badge {{ $st[0] }}">{{ $st[1] }}</span>@endif
                </div>
            @empty
                <div class="empty">Belum ada data harga.</div>
            @endforelse
        </div>

        {{ $riwayat->links() }}
    </div>
</div>
<script>
(() => {
    const form = document.getElementById('formHarga');
    const now = Number(form.dataset.harga);
    const input = document.getElementById('harga');
    const info = document.getElementById('info');
    const angka = () => Number(input.value.replace(/\D/g, ''));

    function cek() {
        const n = angka();
        input.value = n ? n.toLocaleString('id-ID') : '';
        info.textContent = n ? `Rp ${input.value} / kg` : '';
        if (n && now) {
            const persen = (n - now) / now * 100;
            info.textContent += ` (${persen > 0 ? '+' : ''}${persen.toFixed(1)}% dari harga sekarang)`;
        }
    }
    input.addEventListener('input', cek);
    cek();

    form.addEventListener('submit', e => {
        const n = angka();
        if (now && Math.abs(n - now) / now > 0.2 &&
            !confirm(`Harga berubah jadi Rp ${input.value} / kg. Yakin?`)) e.preventDefault();
    });
})();
</script>
@endsection