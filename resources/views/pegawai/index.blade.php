@extends('layouts.app')

@section('title', 'Kelola Pegawai')
@section('subtitle', 'Tambah akun, reset kata sandi, atau hapus akses pegawai')

@section('content')
<div class="card pegawai-panel">
    <div class="head-row">
        <div>
            <h2>Akun Pegawai (Pemasaran)</h2>
            <p class="muted-note">Total {{ $pegawai->count() }} akun pegawai aktif. Menghapus akun mencabut akses; riwayat transaksi tetap tersimpan.</p>
        </div>
        <button type="button" class="btn sm" data-dialog-open="tambahPegawaiDialog">+ Tambah Akun Pegawai</button>
    </div>

    <div class="tw">
        <table class="pegawai-table">
            <thead>
                <tr><th>Pegawai</th><th>Email</th><th>No. HP / WA</th><th>Aksi</th></tr>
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
                    <td class="pegawai-actions">
                        <button type="button" class="btn sm ghost" data-dialog-open="resetSandiDialog-{{ $item->id }}">Reset Sandi</button>
                        <button type="button" class="btn sm danger-outline" data-dialog-open="hapusPegawaiDialog-{{ $item->id }}">Hapus Akun</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Belum ada akun pegawai.</td></tr>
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

    <dialog class="app-modal confirm-modal" id="hapusPegawaiDialog-{{ $item->id }}" aria-labelledby="hapusPegawaiTitle-{{ $item->id }}">
        <div class="modal-heading">
            <div>
                <h2 id="hapusPegawaiTitle-{{ $item->id }}">Hapus Akun Pegawai?</h2>
                <p>{{ $item->name }} · {{ $item->email }}</p>
            </div>
            <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
        </div>
        <p>Akun ini tidak dapat digunakan untuk masuk lagi. Riwayat transaksi pegawai tetap tersimpan.</p>
        <form method="post" action="{{ route('pegawai.destroy', $item) }}">
            @csrf
            @method('DELETE')
            <div class="modal-actions">
                <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                <button type="submit" class="btn danger-button">Ya, Hapus Akun</button>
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
