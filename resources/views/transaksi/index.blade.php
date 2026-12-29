@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('subtitle', auth()->user()->isPemilik() ? 'Catat dan ubah penjualan telur' : 'Catat dan ubah penjualan yang Anda input')

@section('content')
@php
    use App\Support\Fmt;
    $pemilik = auth()->user()->isPemilik();
    $hariIni = now()->toDateString();
    $pelangganUmum = \App\Http\Controllers\TransaksiController::PELANGGAN_UMUM;
@endphp

{{-- Riwayat transaksi --}}
<div class="card transaction-history" data-paginasi-kontainer>
        <div class="head-row">
            <h2>{{ $pemilik ? 'Riwayat transaksi' : 'Riwayat transaksi Anda' }}</h2>
            <button type="button" class="btn sm" id="bukaFormTransaksi">
                {{ $edit ? 'Ubah penjualan' : '+ Catat penjualan' }}
            </button>
        </div>

        <form method="get" action="{{ route('transaksi.index') }}" class="transaction-date-filter">
            <div class="f">
                <label for="bulan">Bulan</label>
                <input id="bulan" type="month" name="bulan" value="{{ $bulan }}">
            </div>
            <button type="submit" class="btn sm">Tampilkan</button>
            @if ($bulan)
                <a href="{{ route('transaksi.index', ['semua_bulan' => 1]) }}" class="btn sm ghost">Semua bulan</a>
            @else
                <a href="{{ route('transaksi.index', ['bulan' => now()->format('Y-m')]) }}" class="btn sm ghost">Bulan ini</a>
            @endif
        </form>
        @error('bulan')<div class="err-t">{{ $message }}</div>@enderror

        @include('partials.paginasi-klien')

        {{-- Tabel (desktop) --}}
        <div class="tw only-d">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Pelanggan</th><th>Kg</th><th>Total</th>
                        @if ($pemilik)<th>Diubah oleh</th>@endif
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($transaksi as $t)
                    <tr class="page-row">
                        <td>{{ Fmt::tglPendek($t->tanggal) }}</td>
                        <td>@include('partials.nama', ['nama' => $t->pelanggan->nama ?? 'Pelanggan Umum'])</td>
                        <td>{{ Fmt::angka($t->jumlah_kg) }}</td>
                        <td>{{ Fmt::rp($t->total_harga) }}</td>
                        @if ($pemilik)
                            <td>
                                @if ($t->diubahOleh)
                                    {{ $t->diubahOleh->name }}
                                    <small class="customer-creator-role">({{ $t->diubahOleh->isPemilik() ? 'Pemilik' : 'Pegawai' }})</small>
                                @else
                                    <span class="customer-creator">-<small>(Belum diubah)</small></span>
                                @endif
                            </td>
                        @endif
                        <td class="aksi"><a href="{{ route('transaksi.index', ['ubah' => $t->id]) }}">Ubah</a></td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $pemilik ? 6 : 5 }}" class="empty">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar (ponsel) --}}
        <div class="only-m">
            @forelse ($transaksi as $t)
                <div class="li page-row">
                    <div>
                        <b>{{ $t->pelanggan->nama ?? 'Pelanggan Umum' }}</b>
                        <small>{{ Fmt::tgl($t->tanggal) }} · {{ Fmt::angka($t->jumlah_kg) }} kg</small>
                    </div>
                    <div class="li-r">
                        <strong>{{ Fmt::rp($t->total_harga) }}</strong>
                        <span class="aksi"><a href="{{ route('transaksi.index', ['ubah' => $t->id]) }}">Ubah</a></span>
                    </div>
                    @if ($pemilik)
                        <small>
                            Diubah oleh:
                            @if ($t->diubahOleh)
                                {{ $t->diubahOleh->name }} ({{ $t->diubahOleh->isPemilik() ? 'Pemilik' : 'Pegawai' }})
                            @else
                                Belum diubah
                            @endif
                        </small>
                    @endif
                </div>
            @empty
                <div class="empty">Belum ada transaksi.</div>
            @endforelse
        </div>

</div>

{{-- Form transaksi hanya tampil setelah tombol dipilih; otomatis terbuka untuk ubah atau validasi gagal. --}}
<dialog class="app-modal" id="formTransaksiDialog" aria-labelledby="formTransaksiTitle">
    <div class="modal-heading">
        <div>
            <h2 id="formTransaksiTitle">{{ $edit ? 'Ubah penjualan' : 'Catat penjualan' }}</h2>
            <p>{{ $edit ? 'Perbarui data penjualan' : 'Masukkan data penjualan telur' }}</p>
        </div>
        <button type="button" class="modal-close" data-tutup-form-transaksi aria-label="Tutup">×</button>
    </div>
    <form method="post" action="{{ $edit ? route('transaksi.update', $edit) : route('transaksi.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="f">
            <label for="tanggal">Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $edit ? $edit->tanggal->toDateString() : $hariIni) }}" @unless ($edit) min="{{ $hariIni }}" @endunless required @if ($edit) readonly @endif>
            @error('tanggal')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="pelanggan">Pelanggan</label>
            <div class="customer-picker" id="customerPicker">
                <div class="customer-picker-control">
                    <input id="pelanggan" type="text" name="pelanggan_nama" value="{{ old('pelanggan_nama', $edit ? ($edit->pelanggan->nama ?? $pelangganUmum) : '') }}" maxlength="100" placeholder="Ketik atau pilih nama pelanggan" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="customerOptions">
                    <button class="customer-picker-toggle" type="button" aria-label="Tampilkan daftar pelanggan" aria-expanded="false" aria-controls="customerOptions">▾</button>
                </div>
                <div class="customer-picker-options" id="customerOptions" role="listbox" hidden>
                    @foreach ($pelanggan as $p)
                        <button type="button" class="customer-picker-option" role="option" data-customer-name="{{ $p->nama }}">{{ $p->nama }}</button>
                    @endforeach
                    <button type="button" class="customer-picker-option" role="option" data-customer-name="{{ $pelangganUmum }}">{{ $pelangganUmum }}</button>
                    <small class="hint">Tidak ada nama yang cocok? Ketik nama pelanggan baru di atas.</small>
                </div>
            </div>
            @error('pelanggan_nama')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="jumlah">Jumlah (kg)</label>
            <input id="jumlah" type="number" name="jumlah_kg" value="{{ old('jumlah_kg', $edit ? (float) $edit->jumlah_kg : '') }}" min="0.01" step="0.01" inputmode="decimal" placeholder="Contoh: 5" required @if ($edit && ! $pemilik) disabled @endif>
            @if ($edit && ! $pemilik)
                <small class="hint">Jumlah kg hanya dapat diubah oleh pemilik usaha.</small>
            @endif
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
        <div class="modal-actions">
            <button type="button" class="btn ghost" data-tutup-form-transaksi>
                {{ $edit ? 'Batal' : 'Tutup' }}
            </button>
            <button type="submit" class="btn">{{ $edit ? 'Simpan perubahan' : 'Simpan transaksi' }}</button>
        </div>
    </form>
</dialog>

<script>
(() => {
    const dialog = document.getElementById('formTransaksiDialog');
    const buka = document.getElementById('bukaFormTransaksi');
    const form = dialog.querySelector('form');
    const pelanggan = document.getElementById('pelanggan');
    const customerPicker = document.getElementById('customerPicker');
    const customerOptions = document.getElementById('customerOptions');
    const customerToggle = customerPicker.querySelector('.customer-picker-toggle');
    const customerItems = Array.from(customerPicker.querySelectorAll('.customer-picker-option'));

    function tutupDaftarPelanggan() {
        customerOptions.hidden = true;
        pelanggan.setAttribute('aria-expanded', 'false');
        customerToggle.setAttribute('aria-expanded', 'false');
    }

    function bukaDaftarPelanggan() {
        customerOptions.hidden = false;
        pelanggan.setAttribute('aria-expanded', 'true');
        customerToggle.setAttribute('aria-expanded', 'true');
        customerItems.forEach(item => { item.hidden = false; });
    }

    function saringPelanggan() {
        const kataKunci = pelanggan.value.trim().toLocaleLowerCase('id');
        customerItems.forEach(item => {
            item.hidden = kataKunci !== '' && !item.textContent.trim().toLocaleLowerCase('id').includes(kataKunci);
        });
    }

    function tutupFormBaru() {
        form.reset();
        document.getElementById('harga').value = '';
        document.getElementById('total').value = '';
        tutupDaftarPelanggan();
        dialog.close();
    }

    pelanggan.addEventListener('focus', bukaDaftarPelanggan);
    pelanggan.addEventListener('click', bukaDaftarPelanggan);
    pelanggan.addEventListener('input', () => {
        saringPelanggan();
        pelanggan.setCustomValidity('');
    });

    customerToggle.addEventListener('click', () => {
        if (customerOptions.hidden) {
            pelanggan.focus();
            bukaDaftarPelanggan();
        } else {
            tutupDaftarPelanggan();
        }
    });

    customerItems.forEach(item => {
        item.addEventListener('click', () => {
            pelanggan.value = item.dataset.customerName;
            pelanggan.setCustomValidity('');
            tutupDaftarPelanggan();
        });
    });

    document.addEventListener('click', event => {
        if (!customerPicker.contains(event.target)) tutupDaftarPelanggan();
    });

    pelanggan.addEventListener('keydown', event => {
        if (event.key === 'Escape') tutupDaftarPelanggan();
    });

    form.addEventListener('submit', event => {
        if (!pelanggan.value.trim()) {
            event.preventDefault();
            bukaDaftarPelanggan();
            pelanggan.focus();
            pelanggan.setCustomValidity('Pilih atau ketik nama pelanggan.');
            pelanggan.reportValidity();
        }
    });
    pelanggan.addEventListener('input', () => pelanggan.setCustomValidity(''));

    buka.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-tutup-form-transaksi]').forEach(button => {
        button.addEventListener('click', () => {
            @if ($edit)
                window.location.href = @json(route('transaksi.index'));
            @else
                tutupFormBaru();
            @endif
        });
    });

    dialog.addEventListener('click', event => {
        if (event.target === dialog) {
            @if ($edit)
                window.location.href = @json(route('transaksi.index'));
            @else
                tutupFormBaru();
            @endif
        }
    });

    @if ($edit || $errors->any())
        dialog.showModal();
    @endif
})();
</script>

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