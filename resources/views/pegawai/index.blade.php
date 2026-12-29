@extends('layouts.app')

@section('title', 'Akun Pengguna')
@section('subtitle', 'Kelola akun pemilik dan pegawai pemasaran')

@section('content')
<div class="card pegawai-panel">
    <form method="get" action="{{ route('pegawai.index') }}" class="pegawai-status-filter">
        <label for="statusPegawai">Status seluruh akun</label>
        <select id="statusPegawai" name="status">
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Diarsipkan</option>
            <option value="semua" @selected($status === 'semua')>Semua</option>
        </select>
        <button type="submit" class="btn sm ghost">Tampilkan</button>
        <span class="muted-note">Menampilkan {{ $akunPemilik->count() + $pegawai->count() }} akun</span>
    </form>

    <h2>Akun Pemilik</h2>
    <p class="muted-note">Akun pemilik usaha yang memiliki akses penuh ke aplikasi.</p>
    <div class="tw">
        <table class="pegawai-table">
            <thead>
                <tr><th>Pemilik</th><th>Email</th><th>No. HP / WA</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse ($akunPemilik as $item)
                @php
                    $namaKata = preg_split('/\s+/', trim($item->name));
                    $inisialPemilik = mb_strtoupper(mb_substr($namaKata[0], 0, 1) . (count($namaKata) > 1 ? mb_substr($namaKata[1], 0, 1) : ''));
                @endphp
                <tr>
                    <td>
                        <span class="pegawai-identitas">
                            <span class="pegawai-avatar">{{ $inisialPemilik }}</span>
                            <span><b>{{ $item->name }}</b><small>Pemilik Usaha</small></span>
                        </span>
                    </td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->no_telepon ?: '-' }}</td>
                    <td><span class="pegawai-status {{ $item->aktif ? 'is-active' : 'is-archived' }}">{{ $item->aktif ? 'Aktif' : 'Diarsipkan' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Belum ada akun pemilik untuk status ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="head-row">
        <div>
            <h2>Akun Pegawai</h2>
            <p class="muted-note">Akun yang diarsipkan tidak dapat masuk. Riwayat transaksi tetap tersimpan dan akun dapat diaktifkan kembali.</p>
        </div>
        <button type="button" class="btn sm" data-dialog-open="tambahPegawaiDialog">+ Tambah Akun Pegawai</button>
    </div>

    <div class="tw">
        <table class="pegawai-table">
            <thead>
                <tr><th>Pegawai</th><th>Email</th><th>No. HP / WA</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($pegawai as $item)
                @php
                    $namaKata = preg_split('/\s+/', trim($item->name));
                    $inisialPegawai = mb_strtoupper(mb_substr($namaKata[0], 0, 1) . (count($namaKata) > 1 ? mb_substr($namaKata[1], 0, 1) : ''));
                @endphp
                <tr>
                    <td>
                        <span class="pegawai-identitas">
                            <span class="pegawai-avatar">{{ $inisialPegawai }}</span>
                            <span><b>{{ $item->name }}</b><small>Pegawai (Pemasaran)</small></span>
                        </span>
                    </td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->no_telepon ?: '-' }}</td>
                    <td><span class="pegawai-status {{ $item->aktif ? 'is-active' : 'is-archived' }}">{{ $item->aktif ? 'Aktif' : 'Diarsipkan' }}</span></td>
                    <td class="pegawai-actions">
                        @if ($item->aktif)
                            <button type="button" class="btn sm ghost" data-dialog-open="resetSandiDialog-{{ $item->id }}">Reset Sandi</button>
                        @endif
                        <button type="button" class="btn sm {{ $item->aktif ? 'danger-outline' : 'ghost' }}" data-dialog-open="ubahStatusPegawaiDialog-{{ $item->id }}">
                            {{ $item->aktif ? 'Arsipkan' : 'Aktifkan' }}
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">{{ $status === 'aktif' ? 'Belum ada akun pegawai aktif.' : ($status === 'nonaktif' ? 'Belum ada akun pegawai yang diarsipkan.' : 'Belum ada akun pegawai.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<dialog class="app-modal" id="tambahPegawaiDialog" aria-labelledby="tambahPegawaiTitle">
    <div class="modal-heading">
        <div>
            <h2 id="tambahPegawaiTitle">Tambah Akun Pegawai</h2>
            <p>Buat akun akses pemasaran baru</p>
        </div>
        <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
    </div>
    <form method="post" action="{{ route('pegawai.store') }}">
        @csrf
        <div class="f">
            <label for="name">Nama pegawai</label>
            <input id="name" name="name" value="{{ old('name') }}" maxlength="255" placeholder="Contoh: Siti Aminah" required>
            @error('name')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="email">Email pegawai</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" placeholder="pegawai@email.com" required>
            @error('email')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="no_telepon">No. HP / WA pegawai</label>
            <input id="no_telepon" class="phone-only-digits" type="tel" name="no_telepon" value="{{ old('no_telepon') }}" minlength="8" maxlength="15" inputmode="numeric" pattern="[0-9]{8,15}" autocomplete="tel" title="Masukkan 8–15 digit angka, contoh 081234567890" placeholder="081234567890">
            <small class="hint">Gunakan 8–15 digit angka tanpa spasi atau tanda baca.</small>
            @error('no_telepon')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="password">Kata sandi awal</label>
            <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
            @error('password')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ketik ulang kata sandi" required>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn ghost" data-dialog-close>Batal</button>
            <button type="submit" class="btn">Simpan Akun</button>
        </div>
    </form>
</dialog>

@foreach ($pegawai as $item)
    <dialog class="app-modal" id="resetSandiDialog-{{ $item->id }}" aria-labelledby="resetSandiTitle-{{ $item->id }}">
        <div class="modal-heading">
            <div>
                <h2 id="resetSandiTitle-{{ $item->id }}">Reset Sandi Pegawai</h2>
                <p>{{ $item->name }}</p>
            </div>
            <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
        </div>
        @if ((string) old('reset_user') === (string) $item->id && $errors->has('password'))
            <div class="err-t modal-error" role="alert">{{ $errors->first('password') }}</div>
        @endif
        <form method="post" action="{{ route('pegawai.reset-sandi', $item) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="reset_user" value="{{ $item->id }}">
            <div class="f">
                <label for="reset-password-{{ $item->id }}">Kata sandi baru</label>
                <input id="reset-password-{{ $item->id }}" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="f">
                <label for="reset-password-confirm-{{ $item->id }}">Ulangi kata sandi baru</label>
                <input id="reset-password-confirm-{{ $item->id }}" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ketik ulang kata sandi" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                <button type="submit" class="btn">Simpan Sandi Baru</button>
            </div>
        </form>
    </dialog>

    <dialog class="app-modal confirm-modal" id="ubahStatusPegawaiDialog-{{ $item->id }}" aria-labelledby="ubahStatusPegawaiTitle-{{ $item->id }}">
        <div class="modal-heading">
            <div>
                <h2 id="ubahStatusPegawaiTitle-{{ $item->id }}">{{ $item->aktif ? 'Arsipkan Akun Pegawai?' : 'Aktifkan Akun Pegawai?' }}</h2>
                <p>{{ $item->name }} · {{ $item->email }}</p>
            </div>
            <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
        </div>
        <p>
            @if ($item->aktif)
                Pegawai ini tidak dapat masuk setelah diarsipkan. Riwayat transaksi tetap tersimpan dan akun dapat diaktifkan kembali kapan saja.
            @else
                Pegawai ini dapat masuk kembali dan menggunakan fitur pemasaran setelah akunnya diaktifkan.
            @endif
        </p>
        <form method="post" action="{{ route('pegawai.status', $item) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="aktif" value="{{ $item->aktif ? 0 : 1 }}">
            <div class="modal-actions">
                <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                <button type="submit" class="btn {{ $item->aktif ? 'danger-button' : '' }}">Ya, {{ $item->aktif ? 'Arsipkan' : 'Aktifkan' }}</button>
            </div>
        </form>
    </dialog>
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

    @if ($errors->any() && ! old('reset_user'))
        document.getElementById('tambahPegawaiDialog').showModal();
    @elseif (old('reset_user'))
        var dialogReset = document.getElementById('resetSandiDialog-{{ old('reset_user') }}');
        if (dialogReset) dialogReset.showModal();
    @endif
})();
</script>
@endsection
