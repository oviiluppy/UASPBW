@extends('layouts.app')

@section('title', 'Persediaan')
@section('subtitle', 'Catat telur masuk, kurangi stok, dan pantau stok')

@section('content')
@php
    use App\Support\Fmt;

    // Dua form memakai nama kolom yang sama, jadi isian lama hanya dipakai di form yang dikirim.
    $formDikirim = old('_form');
    $nilai = fn ($kolom, $form, $bawaan = null) => $formDikirim === $form ? old($kolom, $bawaan) : $bawaan;
    $hariIni = now()->toDateString();
@endphp

<div class="card stok-m only-m">
    <small>Stok saat ini</small>
    <b>{{ Fmt::kg($stok) }}</b>
</div>

<div class="inventory-layout">
    <div class="inventory-forms">
        {{-- Catat telur masuk --}}
        <div class="card">
            <h2>Catat telur masuk</h2>
            <form method="post" action="{{ route('persediaan.store') }}">
                @csrf
                <input type="hidden" name="_form" value="masuk">
                <div class="f">
                    <label for="m_tanggal">Tanggal</label>
                    <input id="m_tanggal" type="date" name="tanggal" value="{{ $nilai('tanggal', 'masuk', $hariIni) }}" min="{{ $hariIni }}" required>
                    @if ($pesan = $errors->masuk->first('tanggal'))<div class="err-t">{{ $pesan }}</div>@endif
                </div>
                <div class="f">
                    <label for="m_jumlah">Jumlah (kg)</label>
                    <input id="m_jumlah" type="number" name="jumlah_kg" value="{{ $nilai('jumlah_kg', 'masuk') }}" step="0.01" min="0.01" inputmode="decimal" placeholder="Contoh: 25" required>
                    @if ($pesan = $errors->masuk->first('jumlah_kg'))<div class="err-t">{{ $pesan }}</div>@endif
                </div>
                <div class="f">
                    <label for="m_catatan">Catatan</label>
                    <input id="m_catatan" type="text" name="keterangan" value="{{ $nilai('keterangan', 'masuk') }}" maxlength="255" placeholder="Contoh: Hasil panen pagi">
                    @if ($pesan = $errors->masuk->first('keterangan'))<div class="err-t">{{ $pesan }}</div>@endif
                </div>
                <button type="submit" class="btn full">Simpan</button>
            </form>
        </div>

        {{-- Kurangi stok --}}
        <div class="card inventory-reduce">
            <h2>Kurangi stok</h2>
            <form method="post" action="{{ route('persediaan.kurangi') }}">
                @csrf
                <input type="hidden" name="_form" value="kurangi">
                <div class="f">
                    <label for="k_tanggal">Tanggal</label>
                    <input id="k_tanggal" type="date" name="tanggal" value="{{ $nilai('tanggal', 'kurangi', $hariIni) }}" min="{{ $hariIni }}" required>
                    @if ($pesan = $errors->kurangi->first('tanggal'))<div class="err-t">{{ $pesan }}</div>@endif
                </div>
                <div class="f">
                    <label for="k_jumlah">Jumlah (kg)</label>
                    <input id="k_jumlah" type="number" name="jumlah_kg" value="{{ $nilai('jumlah_kg', 'kurangi') }}" step="0.01" min="0.01" inputmode="decimal" placeholder="Contoh: 1,5" required>
                    @if ($pesan = $errors->kurangi->first('jumlah_kg'))<div class="err-t">{{ $pesan }}</div>@endif
                </div>
                <div class="f">
                    <label for="k_alasan">Alasan (pecah, rusak, busuk)</label>
                    <input id="k_alasan" type="text" name="keterangan" value="{{ $nilai('keterangan', 'kurangi') }}" maxlength="255" placeholder="Contoh: Telur pecah" required>
                    @if ($pesan = $errors->kurangi->first('keterangan'))<div class="err-t">{{ $pesan }}</div>@endif
                </div>
                <button type="submit" class="btn ghost full">Kurangi stok</button>
            </form>
        </div>
    </div>

    {{-- Riwayat pergerakan stok --}}
    <div class="card inventory-history" data-paginasi-kontainer>
        <h2>Riwayat pergerakan stok</h2>
        @include('partials.paginasi-klien')

        <div class="tw only-d">
            <table>
                <thead>
                    <tr><th>Tanggal</th><th>Jenis</th><th>Jumlah (kg)</th><th>Keterangan</th><th>Stok akhir (kg)</th></tr>
                </thead>
                <tbody>
                @forelse ($riwayat as $r)
                    @php
                        $ket = $r->transaksi
                            ? 'Penjualan ' . ($r->transaksi->pelanggan->nama ?? 'Pelanggan Umum')
                            : $r->keterangan;
                    @endphp
                    <tr class="page-row">
                        <td>{{ Fmt::tglPendek($r->tanggal) }}</td>
                        <td><span class="badge {{ $r->jenis }}">{{ $r->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}</span></td>
                        <td>{{ Fmt::angka($r->jumlah_kg) }}</td>
                        <td>{{ $ket }}</td>
                        <td>{{ Fmt::angka($stokAkhir[$r->id] ?? 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada pergerakan stok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="only-m">
            @forelse ($riwayat as $r)
                @php
                    $ket = $r->transaksi
                        ? 'Penjualan ' . ($r->transaksi->pelanggan->nama ?? 'Pelanggan Umum')
                        : $r->keterangan;
                @endphp
                <div class="li page-row">
                    <div>
                        <b>{{ $ket }}</b>
                        <small>{{ Fmt::tgl($r->tanggal) }} · stok akhir {{ Fmt::angka($stokAkhir[$r->id] ?? 0) }} kg</small>
                    </div>
                    <span class="li-r">
                        <span class="badge {{ $r->jenis }}">{{ $r->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}</span>
                        <strong>{{ Fmt::angka($r->jumlah_kg) }} kg</strong>
                    </span>
                </div>
            @empty
                <div class="empty">Belum ada pergerakan stok.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
