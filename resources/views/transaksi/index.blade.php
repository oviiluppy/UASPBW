@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('subtitle', auth()->user()->isPemilik() ? 'Catat dan ubah penjualan telur' : 'Catat dan ubah penjualan yang Anda input')

@section('content')
@php
    use App\Support\Fmt;
    $pemilik = auth()->user()->isPemilik();
    $hariIni = now()->toDateString();
@endphp

<div class="cols">
    {{-- Form catat / ubah penjualan --}}
    <div class="card" id="form">
        <h2>{{ $edit ? 'Ubah penjualan' : 'Catat penjualan' }}</h2>
        <form method="post" action="{{ $edit ? route('transaksi.update', $edit) : route('transaksi.store') }}">
            @csrf
            @if ($edit) @method('PUT') @endif

            <div class="f">
                <label for="tanggal">Tanggal</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $edit ? $edit->tanggal->toDateString() : $hariIni) }}" max="{{ $hariIni }}" required @if ($edit) readonly @endif>
                @error('tanggal')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="pelanggan">Pelanggan</label>
                <input id="pelanggan" type="text" name="pelanggan_nama" list="daftar-pelanggan" value="{{ old('pelanggan_nama', $edit->pelanggan->nama ?? '') }}" maxlength="100" placeholder="Ketik atau pilih nama pelanggan" required autocomplete="off">
                <datalist id="daftar-pelanggan">
                    @foreach ($pelanggan as $p)
                        <option value="{{ $p->nama }}"></option>
                    @endforeach
                </datalist>
                @error('pelanggan_nama')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="jumlah">Jumlah (kg)</label>
                <input id="jumlah" type="number" name="jumlah_kg" value="{{ old('jumlah_kg', $edit ? (float) $edit->jumlah_kg : '') }}" min="0.01" step="0.01" inputmode="decimal" placeholder="Contoh: 5" required>
                @error('jumlah_kg')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="harga">Harga per kg (otomatis)</label>
                <input id="harga" type="text" readonly tabindex="-1">
            </div>
            <div class="f">
                <label for="total">Total (otomatis)</label>
                <input id="total" type="text" readonly tabindex="-1">
            </div>
            <button type="submit" class="btn full">{{ $edit ? 'Simpan perubahan' : 'Simpan transaksi' }}</button>
            @if ($edit)
                <a href="{{ route('transaksi.index') }}" class="btn ghost full" style="margin-top:10px">Batal</a>
            @endif
        </form>
    </div>

    {{-- Riwayat transaksi --}}
    <div class="card">
        <h2>{{ $pemilik ? 'Riwayat transaksi' : 'Riwayat transaksi Anda' }}</h2>

        {{-- Tabel (desktop) --}}
        <div class="tw only-d">
            <table>
                <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Kg</th><th>Total</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($transaksi as $t)
                    <tr>
                        <td>{{ Fmt::tglPendek($t->tanggal) }}</td>
                        <td>@include('partials.nama', ['nama' => $t->pelanggan->nama ?? 'Umum'])</td>
                        <td>{{ Fmt::angka($t->jumlah_kg) }}</td>
                        <td>{{ Fmt::rp($t->total_harga) }}</td>
                        <td class="aksi"><a href="{{ route('transaksi.index', ['ubah' => $t->id]) }}#form">Ubah</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar (ponsel) --}}
        <div class="only-m">
            @forelse ($transaksi as $t)
                <div class="li">
                    <div>
                        <b>{{ $t->pelanggan->nama ?? 'Umum' }}</b>
                        <small>{{ Fmt::tgl($t->tanggal) }} · {{ Fmt::angka($t->jumlah_kg) }} kg</small>
                    </div>
                    <div class="li-r">
                        <strong>{{ Fmt::rp($t->total_harga) }}</strong>
                        <span class="aksi"><a href="{{ route('transaksi.index', ['ubah' => $t->id]) }}#form">Ubah</a></span>
                    </div>
                </div>
            @empty
                <div class="empty">Belum ada transaksi.</div>
            @endforelse
        </div>

        {{ $transaksi->links() }}
    </div>
</div>

<script>
(function () {
    // Daftar harga + tanggal mulai berlaku; harga yang dipakai = yang terakhir mulai pada/sebelum tanggal transaksi.
    var daftar = @json($hargaJs);
    var tetap = @json($edit ? (float) $edit->harga_per_kg : null); // saat mengubah, harga lama tidak berubah
    var tgl = document.getElementById('tanggal');
    var jml = document.getElementById('jumlah');
    var hrg = document.getElementById('harga');
    var tot = document.getElementById('total');

    function rp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

    function hargaUntuk(t) {
        if (tetap !== null) return tetap;
        var hasil = null;
        daftar.forEach(function (h) { if (h.mulai <= t) hasil = h.harga; });
        return hasil;
    }

    function hitung() {
        var h = hargaUntuk(tgl.value);
        var kg = parseFloat(jml.value);
        hrg.value = h === null ? 'Belum ada harga pada tanggal ini' : rp(h);
        tot.value = (h !== null && kg > 0) ? rp(h * kg) : '';
    }

    tgl.addEventListener('input', hitung);
    jml.addEventListener('input', hitung);
    hitung();
})();
</script>
@endsection