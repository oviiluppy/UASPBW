@php use App\Support\Fmt; @endphp
{{-- Tabel (desktop) --}}
<div class="tw only-d">
    <table>
        <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Kg</th><th>Total</th></tr></thead>
        <tbody>
        @forelse ($terbaru as $t)
            <tr>
                <td>{{ Fmt::tglPendek($t->tanggal) }}</td>
                <td>@include('partials.nama', ['nama' => $t->pelanggan->nama ?? 'Pelanggan Umum'])</td>
                <td>{{ Fmt::angka($t->jumlah_kg) }}</td>
                <td>{{ Fmt::rp($t->total_harga) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Daftar (ponsel) --}}
<div class="only-m">
    @forelse ($terbaru as $t)
        <div class="li">
            <div>
                <b>{{ $t->pelanggan->nama ?? 'Pelanggan Umum' }}</b>
                <small>{{ Fmt::tgl($t->tanggal) }} · {{ Fmt::angka($t->jumlah_kg) }} kg</small>
            </div>
            <strong>{{ Fmt::rp($t->total_harga) }}</strong>
        </div>
    @empty
        <div class="empty">Belum ada transaksi.</div>
    @endforelse
</div>