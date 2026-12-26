@extends('layouts.app')

@section('title', auth()->user()->isPemilik() ? 'Laporan' : 'Laporan Penjualan')
@section('subtitle', auth()->user()->isPemilik() ? 'Riwayat transaksi dan persediaan' : 'Penjualan yang Anda catat')

@section('content')
@php
    use App\Support\Fmt;

    $pemilik = auth()->user()->isPemilik();
    $persediaan = $jenis === 'persediaan';
    $judulLaporan = $persediaan ? 'Riwayat Persediaan' : ($pemilik ? 'Riwayat Transaksi' : 'Laporan Penjualan');
    $namaPenggunaLaporan = $penggunaTerpilih
        ? optional($daftarPengguna->firstWhere('id', (int) $penggunaTerpilih))->name
        : null;

    // Keterangan pergerakan stok: penjualan menampilkan nama pelanggan
    $keterangan = fn ($r) => $r->transaksi ? 'Penjualan ' . ($r->transaksi->pelanggan->nama ?? 'Pelanggan Umum') : $r->keterangan;
@endphp

{{-- Judul khusus cetak --}}
<div class="print-only print-report-heading">
    @if ($logoUsaha)
        <img src="{{ asset('storage/' . $logoUsaha) }}" alt="Logo usaha">
    @endif
    <div>
        <h2>Telur Kampung - {{ $judulLaporan }}</h2>
        <p>Periode {{ Fmt::tgl($dari) }} s.d. {{ Fmt::tgl($sampai) }}</p>
        @if ($pemilik && ! $persediaan)
            <p>Diinput oleh: {{ $namaPenggunaLaporan ?: 'Semua pengguna' }}</p>
        @endif
    </div>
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
        <div class="f">
            <label for="orientasi">Orientasi kertas</label>
            <select id="orientasi" name="orientasi">
                <option value="potret" @selected($orientasiCetak === 'potret')>Potret</option>
                <option value="lanskap" @selected($orientasiCetak === 'lanskap')>Lanskap</option>
            </select>
        </div>
        @if ($pemilik && ! $persediaan)
            <div class="f">
                <label for="pengguna">Diinput oleh</label>
                <select id="pengguna" name="pengguna">
                    <option value="">Semua pengguna</option>
                    @foreach ($daftarPengguna as $pengguna)
                        <option value="{{ $pengguna->id }}" @selected((string) $penggunaTerpilih === (string) $pengguna->id)>
                            {{ $pengguna->name }} ({{ $pengguna->isPemilik() ? 'Admin' : 'Pegawai' }})
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" class="btn ghost only-d" onclick="window.print()">Cetak</button>
    </div>
    @error('dari')<div class="err-t">{{ $message }}</div>@enderror
    @error('sampai')<div class="err-t">{{ $message }}</div>@enderror
    @error('jenis')<div class="err-t">{{ $message }}</div>@enderror
    @error('orientasi')<div class="err-t">{{ $message }}</div>@enderror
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

    {{-- Menu jumlah baris --}}
    <div class="report-pagination noprint">
        <label>Baris per halaman
            <select id="jumlahBaris">
                <option value="2">2</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </label>
        <span id="jumlahDitampilkan" class="report-count" aria-live="polite"></span>
        <button type="button" class="btn ghost" id="sebelumnya">Sebelumnya</button>
        <span id="infoHalaman"></span>
        <button type="button" class="btn ghost" id="berikutnya">Berikutnya</button>
    </div>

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
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        @if ($pemilik)
                            <th>Diinput oleh</th>
                        @endif
                        <th>Kg</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($baris as $t)
                    <tr>
                        <td>{{ Fmt::tglPendek($t->tanggal) }}</td>
                        <td>@include('partials.nama', ['nama' => $t->pelanggan->nama ?? 'Pelanggan Umum'])</td>
                        @if ($pemilik)
                            <td>
                                {{ $t->user->name ?? '-' }}
                                @if ($t->user)
                                    <small>({{ $t->user->isPemilik() ? 'Pemilik' : 'Pegawai' }})</small>
                                @endif
                                @if ($t->pengubah)
                                    <br><small>Diubah: {{ $t->pengubah->isPemilik() ? 'Pemilik' : 'Pegawai' }}, {{ $t->updated_at->format('d/m/Y H:i') }}</small>
                                @endif
                            </td>
                        @endif
                        <td>{{ Fmt::angka($t->jumlah_kg) }}</td>
                        <td>{{ Fmt::rp($t->total_harga) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $pemilik ? 5 : 4 }}" class="empty">Tidak ada transaksi pada periode ini.</td></tr>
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
                    <div>
                        <b>{{ $r->pelanggan->nama ?? 'Pelanggan Umum' }}</b>
                        <small>{{ Fmt::tgl($r->tanggal) }} · {{ Fmt::angka($r->jumlah_kg) }} kg</small>
                        @if ($pemilik && $r->user)
                            <small>Diinput: {{ $r->user->isPemilik() ? 'Pemilik' : 'Pegawai' }}</small>
                        @endif
                    </div>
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
            @if ($pemilik)
                <span><b>Sisa stok:</b> {{ Fmt::kg($stokSaatIni) }}</span>
            @endif
        @endif
    </div>
</div>

<button type="button" class="btn ghost full only-m noprint" style="margin-top:16px" onclick="window.print()">Cetak</button>

<style>
    @media screen { .sembunyi { display: none !important; } }
</style>
<script>
(() => {
    const pilihan = document.getElementById('jumlahBaris');
    const tabel = [...document.querySelectorAll('.tw tbody tr')].filter(baris => !baris.querySelector('.empty'));
    const ponsel = [...document.querySelectorAll('.card .only-m > .li')];
    const sebelum = document.getElementById('sebelumnya');
    const sesudah = document.getElementById('berikutnya');
    const jumlahDitampilkan = document.getElementById('jumlahDitampilkan');
    const totalBaris = tabel.length;
    let halaman = 1;

    function tampilkan() {
        const perHalaman = Number(pilihan.value);
        const total = Math.max(1, Math.ceil(tabel.length / perHalaman));
        [tabel, ponsel].forEach(daftar => daftar.forEach((baris, i) => {
            baris.classList.toggle('sembunyi', Math.floor(i / perHalaman) !== halaman - 1);
        }));
        const awal = totalBaris === 0 ? 0 : (halaman - 1) * perHalaman + 1;
        const akhir = Math.min(halaman * perHalaman, totalBaris);
        jumlahDitampilkan.textContent = `Menampilkan ${awal}–${akhir} dari ${totalBaris}`;
        document.getElementById('infoHalaman').textContent = `Halaman ${halaman} dari ${total}`;
        sebelum.disabled = halaman === 1;
        sesudah.disabled = halaman === total;
    }

    sebelum.addEventListener('click', () => { halaman--; tampilkan(); });
    sesudah.addEventListener('click', () => { halaman++; tampilkan(); });
    pilihan.addEventListener('change', () => { halaman = 1; tampilkan(); });
    tampilkan();
})();
</script>
@endsection