@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('subtitle', 'Kelola data pembeli')

@section('content')
@php $pemilik = auth()->user()->isPemilik(); @endphp

<div class="card customer-panel" data-paginasi-kontainer>
    <div class="head-row">
        <div>
            <h2>Daftar pelanggan</h2>
            <p class="muted-note">
                Total {{ $pelanggan->count() }} pelanggan{{ $status === 'semua' ? '' : ' '.$status }}
            </p>
        </div>
        <div class="customer-head-actions">
            @if ($pemilik)
                <form method="get" action="{{ route('pelanggan.index') }}" class="customer-status-filter">
                    <label for="statusPelanggan">Status pelanggan</label>
                    <select id="statusPelanggan" name="status">
                        <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                        <option value="semua" @selected($status === 'semua')>Semua</option>
                    </select>
                    <button type="submit" class="btn sm ghost">Tampilkan</button>
                </form>
            @endif
            <button type="button" class="btn sm" data-dialog-open="tambahPelangganDialog">+ Tambah pelanggan</button>
        </div>
    </div>

    @include('partials.paginasi-klien')

    <div class="tw only-d">
        <table class="customer-table">
            <thead>
                <tr>
                    <th>Nama</th><th>No. telepon</th><th>Alamat</th><th>Ditambahkan oleh</th>
                    @if ($pemilik)<th>Diubah oleh</th>@endif
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pelanggan as $p)
                @php
                    $namaKata = preg_split('/\s+/', trim($p->nama));
                    $inisialPelanggan = mb_strtoupper(mb_substr($namaKata[0], 0, 1) . (count($namaKata) > 1 ? mb_substr($namaKata[1], 0, 1) : ''));
                    $pencatat = $p->user ?? $p->transaksiDenganPencatat?->user;
                @endphp
                <tr class="page-row">
                    <td>
                        <span class="customer-identitas">
                            <span class="customer-avatar">{{ $inisialPelanggan }}</span>
                            <b>{{ $p->nama }}</b>
                        </span>
                        @if (! $p->aktif)<small class="customer-creator-role">Diarsipkan</small>@endif
                    </td>
                    <td>{{ $p->no_telepon ?: '-' }}</td>
                    <td>{{ $p->alamat ?: '-' }}</td>
                    <td>
                        @if ($pencatat)
                            {{ $pencatat->name }}
                            <small class="customer-creator-role">({{ $pencatat->isPemilik() ? 'Pemilik' : 'Pegawai' }})</small>
                        @else
                            <span class="customer-creator">-<small>(Belum tercatat)</small></span>
                        @endif
                    </td>
                    @if ($pemilik)
                        <td>
                            @if ($p->diubahOleh)
                                {{ $p->diubahOleh->name }}
                                <small class="customer-creator-role">({{ $p->diubahOleh->isPemilik() ? 'Pemilik' : 'Pegawai' }})</small>
                            @else
                                <span class="customer-creator">-<small>(Belum diubah)</small></span>
                            @endif
                        </td>
                    @endif
                    <td class="customer-actions">
                        <button type="button" class="btn sm ghost" data-dialog-open="ubahPelangganDialog-{{ $p->id }}">Ubah</button>
                        @if ($pemilik)
                            @if (! $p->aktif)
                                <button type="button" class="btn sm ghost" data-dialog-open="ubahStatusPelangganDialog-{{ $p->id }}">Aktifkan</button>
                            @elseif ($p->transaksi_count > 0)
                                <button type="button" class="btn sm danger-outline" data-dialog-open="ubahStatusPelangganDialog-{{ $p->id }}">Arsipkan</button>
                            @else
                                <form method="post" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus pelanggan ' . $p->nama . '?') }})">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn sm danger-outline">Hapus</button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $pemilik ? 6 : 5 }}" class="empty">Belum ada pelanggan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="only-m">
        @forelse ($pelanggan as $p)
            <div class="pel customer-mobile page-row">
                @php $pencatat = $p->user ?? $p->transaksiDenganPencatat?->user; @endphp
                <span class="customer-identitas">
                    <span class="customer-avatar">{{ collect(explode(' ', trim($p->nama)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') }}</span>
                    <b>{{ $p->nama }}</b>
                </span>
                @if (! $p->aktif)<small class="customer-creator-role">Diarsipkan</small>@endif
                <small>{{ $p->no_telepon ?: '-' }}</small>
                <small>{{ $p->alamat ?: 'Alamat belum diisi' }}</small>
                <small>
                    Ditambahkan oleh:
                    @if ($pencatat)
                        {{ $pencatat->name }} ({{ $pencatat->isPemilik() ? 'Pemilik' : 'Pegawai' }})
                    @else
                        Belum tercatat
                    @endif
                </small>
                @if ($pemilik)
                    <small>
                        Diubah oleh:
                        @if ($p->diubahOleh)
                            {{ $p->diubahOleh->name }} ({{ $p->diubahOleh->isPemilik() ? 'Pemilik' : 'Pegawai' }})
                        @else
                            Belum diubah
                        @endif
                    </small>
                @endif
                <div class="customer-actions">
                    <button type="button" class="btn sm ghost" data-dialog-open="ubahPelangganDialog-{{ $p->id }}">Ubah</button>
                    @if ($pemilik)
                        @if (! $p->aktif)
                            <button type="button" class="btn sm ghost" data-dialog-open="ubahStatusPelangganDialog-{{ $p->id }}">Aktifkan</button>
                        @elseif ($p->transaksi_count > 0)
                            <button type="button" class="btn sm danger-outline" data-dialog-open="ubahStatusPelangganDialog-{{ $p->id }}">Arsipkan</button>
                        @else
                            <form method="post" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus pelanggan ' . $p->nama . '?') }})">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn sm danger-outline">Hapus</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="empty">Belum ada pelanggan.</div>
        @endforelse
    </div>

</div>

<dialog class="app-modal" id="tambahPelangganDialog" aria-labelledby="tambahPelangganTitle">
    <div class="modal-heading">
        <div>
            <h2 id="tambahPelangganTitle">Tambah pelanggan</h2>
            <p>Masukkan informasi pelanggan baru</p>
        </div>
        <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
    </div>
    <form method="post" action="{{ route('pelanggan.store') }}">
        @csrf
        <div class="f">
            <label for="nama">Nama</label>
            <input id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" placeholder="Contoh: Bu Rina" required>
            @error('nama')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="no_telepon">No. telepon</label>
            <input id="no_telepon" class="phone-only-digits" type="tel" name="no_telepon" value="{{ old('no_telepon') }}" minlength="8" maxlength="15" inputmode="numeric" pattern="[0-9]{8,15}" autocomplete="tel" title="Masukkan 8–15 digit angka, contoh 081234567890" placeholder="Contoh: 081234567890">
            <small class="hint">Gunakan 8–15 digit angka tanpa spasi atau tanda baca.</small>
            @error('no_telepon')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="alamat">Alamat</label>
            <input id="alamat" name="alamat" value="{{ old('alamat') }}" maxlength="1000" placeholder="Contoh: Subang Kota">
            @error('alamat')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="modal-actions">
            <button type="button" class="btn ghost" data-dialog-close>Batal</button>
            <button type="submit" class="btn">Simpan pelanggan</button>
        </div>
    </form>
</dialog>

@foreach ($pelanggan as $p)
    <dialog class="app-modal" id="ubahPelangganDialog-{{ $p->id }}" aria-labelledby="ubahPelangganTitle-{{ $p->id }}">
        <div class="modal-heading">
            <div>
                <h2 id="ubahPelangganTitle-{{ $p->id }}">Ubah data pelanggan</h2>
                <p>{{ $p->nama }}</p>
            </div>
            <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
        </div>
        @if ((string) old('edit_id') === (string) $p->id)
            @foreach (['nama', 'no_telepon', 'alamat'] as $field)
                @error($field)<div class="err-t modal-error" role="alert">{{ $message }}</div>@enderror
            @endforeach
        @endif
        <form method="post" action="{{ route('pelanggan.update', $p) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="edit_id" value="{{ $p->id }}">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="f">
                <label for="edit-nama-{{ $p->id }}">Nama</label>
                <input id="edit-nama-{{ $p->id }}" name="nama" value="{{ old('edit_id') == $p->id ? old('nama') : $p->nama }}" maxlength="100" required>
            </div>
            <div class="f">
                <label for="edit-telepon-{{ $p->id }}">No. telepon</label>
                <input id="edit-telepon-{{ $p->id }}" class="phone-only-digits" type="tel" name="no_telepon" value="{{ old('edit_id') == $p->id ? old('no_telepon') : $p->no_telepon }}" minlength="8" maxlength="15" inputmode="numeric" pattern="[0-9]{8,15}" autocomplete="tel" title="Masukkan 8–15 digit angka, contoh 081234567890">
            </div>
            <div class="f">
                <label for="edit-alamat-{{ $p->id }}">Alamat</label>
                <input id="edit-alamat-{{ $p->id }}" name="alamat" value="{{ old('edit_id') == $p->id ? old('alamat') : $p->alamat }}" maxlength="1000">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                <button type="submit" class="btn">Simpan perubahan</button>
            </div>
        </form>
    </dialog>

    @if ($pemilik && (! $p->aktif || $p->transaksi_count > 0))
        <dialog class="app-modal confirm-modal" id="ubahStatusPelangganDialog-{{ $p->id }}" aria-labelledby="ubahStatusPelangganTitle-{{ $p->id }}">
            <div class="modal-heading">
                <div>
                    <h2 id="ubahStatusPelangganTitle-{{ $p->id }}">{{ $p->aktif ? 'Arsipkan Pelanggan?' : 'Aktifkan Pelanggan?' }}</h2>
                    <p>{{ $p->nama }}</p>
                </div>
                <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
            </div>
            <p>
                @if ($p->aktif)
                    Pelanggan ini tidak akan tersedia untuk transaksi baru. Riwayat transaksi tetap tersimpan dan pelanggan dapat diaktifkan kembali.
                @else
                    Pelanggan ini akan tersedia kembali untuk transaksi baru.
                @endif
            </p>
            <form method="post" action="{{ route('pelanggan.status', $p) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="aktif" value="{{ $p->aktif ? 0 : 1 }}">
                <div class="modal-actions">
                    <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                    <button type="submit" class="btn {{ $p->aktif ? 'danger-button' : '' }}">Ya, {{ $p->aktif ? 'Arsipkan' : 'Aktifkan' }}</button>
                </div>
            </form>
        </dialog>
    @endif
@endforeach

<script>
(() => {
    document.querySelectorAll('[data-dialog-open]').forEach(button => {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.dialogOpen);
            if (dialog) dialog.showModal();
        });
    });

    document.querySelectorAll('dialog [data-dialog-close]').forEach(button => {
        button.addEventListener('click', () => button.closest('dialog').close());
    });

    document.querySelectorAll('dialog.app-modal').forEach(dialog => {
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
    });

    document.querySelectorAll('.phone-only-digits').forEach(input => {
        const keepDigitsOnly = () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 15);
        };
        keepDigitsOnly();
        input.addEventListener('input', keepDigitsOnly);
    });

    @if ($errors->any())
        @if (old('edit_id'))
            var editDialog = document.getElementById('ubahPelangganDialog-{{ old('edit_id') }}');
            if (editDialog) editDialog.showModal();
        @else
            document.getElementById('tambahPelangganDialog').showModal();
        @endif
    @endif
})();
</script>
@endsection
