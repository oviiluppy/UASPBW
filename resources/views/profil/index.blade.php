@extends('layouts.app')

@section('title', $user->isPemilik() ? 'Profil Pemilik Usaha' : 'Profil Saya')
@section('subtitle', 'Kelola informasi profil dan kata sandi akun')

@section('content')
@php
    $inisialProfil = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<dialog class="app-modal profile-modal" id="profileDialog" aria-labelledby="profileTitle" data-initial="{{ $inisialProfil }}">
    <div class="modal-heading">
        <div>
            <h2 id="profileTitle">Ubah Profil</h2>
            <p class="profile-role">{{ $user->isPemilik() ? 'Admin (Pemilik Usaha)' : 'Pegawai (Pemasaran)' }}</p>
        </div>
        <a class="modal-close" href="{{ route('dashboard') }}" aria-label="Tutup">&times;</a>
    </div>

    @if (session('ok'))
        <div class="alert ok profile-alert" role="status">{{ session('ok') }}</div>
    @endif

    <form method="post" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="profile-photo-box">
            <div class="profile-upload-preview" id="profilePhotoPreview">
                @if ($user->foto_path)
                    <img src="{{ asset('storage/' . $user->foto_path) }}" alt="Foto profil {{ $user->name }}">
                @else
                    {{ $inisialProfil }}
                @endif
            </div>
            <div class="profile-photo-controls">
                <label class="profile-file-button" for="foto">Pilih Foto Profil</label>
                <input class="profile-file-input" id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                @if ($user->foto_path)
                    <button type="button" class="profile-remove-photo" id="removeProfilePhoto">Hapus foto (pakai inisial)</button>
                @else
                    <small class="hint">Format JPG, PNG, atau WebP; maksimal 2 MB.</small>
                @endif
                <input type="hidden" name="hapus_foto" id="hapusFoto" value="0">
                @error('foto')<div class="err-t">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="f">
            <label for="name">Nama Lengkap</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
            @error('name')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email" required>
            @error('email')<div class="err-t">{{ $message }}</div>@enderror
        </div>
        <div class="f">
            <label for="no_telepon">No. HP / WA</label>
            <input id="no_telepon" class="phone-only-digits" type="tel" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" minlength="8" maxlength="15" inputmode="numeric" pattern="[0-9]{8,15}" autocomplete="tel" title="Masukkan 8–15 digit angka, contoh 081234567890">
            <small class="hint">Hanya angka (8–15 digit)</small>
            @error('no_telepon')<div class="err-t">{{ $message }}</div>@enderror
        </div>

        <div class="f">
            <label for="password">Kata Sandi Baru <span class="profile-optional">(opsional)</span></label>
            <div class="profile-password-wrap">
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah">
                <button type="button" class="profile-password-toggle" data-password-toggle="password" aria-label="Tampilkan kata sandi">◉</button>
            </div>
            @error('password')<div class="err-t">{{ $message }}</div>@enderror
            <ul class="password-rules">
                <li>Min. 8 karakter</li>
                <li>Huruf besar (A-Z)</li>
                <li>Huruf kecil (a-z)</li>
                <li>Angka (0-9)</li>
                <li>Simbol (!@#...)</li>
            </ul>
        </div>
        <div class="f">
            <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ketik ulang kata sandi">
        </div>

        @if ($user->isPemilik())
            <details class="profile-logo-settings" @if ($errors->has('logo')) open @endif>
                <summary>Logo Usaha <span>(khusus admin)</span></summary>
                <div class="profile-logo-content">
                    @if ($logoUsaha)
                        <div class="profile-logo-preview"><img src="{{ asset('storage/' . $logoUsaha) }}" alt="Logo usaha saat ini"></div>
                    @endif
                    <label for="logo">Unggah logo usaha</label>
                    <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <small class="hint">Tampil pada menu aplikasi, halaman login, dan hasil cetak. Format JPG, PNG, WebP; maksimal 2 MB.</small>
                    @error('logo')<div class="err-t">{{ $message }}</div>@enderror
                    <p class="profile-staff-note">Tambah akun pegawai tersedia di <a href="{{ route('pegawai.index') }}">menu Pegawai</a>.</p>
                </div>
            </details>
            <details class="profile-logo-settings profile-stock-settings" @if ($errors->has('batas_minimum_stok')) open @endif>
                <summary>Batas Peringatan Stok <span>(khusus admin)</span></summary>
                <div class="profile-logo-content">
                    <label for="batas_minimum_stok">Tampilkan peringatan jika stok mencapai atau kurang dari (kg)</label>
                    <input id="batas_minimum_stok" type="number" name="batas_minimum_stok" value="{{ old('batas_minimum_stok', $batasMinimumStok) }}" min="0" max="999999" step="0.01" required>
                    <small class="hint">Default 20 kg. Isi 0 untuk menampilkan peringatan hanya saat stok habis.</small>
                    @error('batas_minimum_stok')<div class="err-t">{{ $message }}</div>@enderror
                </div>
            </details>
        @endif

        <div class="profile-actions">
            <a class="btn ghost" href="{{ route('dashboard') }}">Batal</a>
            <button type="submit" class="btn">Simpan Profil</button>
        </div>
    </form>
</dialog>

<script>
(() => {
    const dialog = document.getElementById('profileDialog');
    if (!dialog.open) dialog.showModal();

    document.querySelectorAll('.phone-only-digits').forEach(input => {
        const keepDigitsOnly = () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 15);
        };
        keepDigitsOnly();
        input.addEventListener('input', keepDigitsOnly);
    });

    const photoInput = document.getElementById('foto');
    const removePhoto = document.getElementById('removeProfilePhoto');
    const removePhotoFlag = document.getElementById('hapusFoto');
    const photoPreview = document.getElementById('profilePhotoPreview');
    const initial = dialog.dataset.initial;

    photoInput.addEventListener('change', () => {
        if (!photoInput.files.length) return;
        removePhotoFlag.value = '0';
        if (removePhoto) removePhoto.hidden = false;
        const imageUrl = URL.createObjectURL(photoInput.files[0]);
        photoPreview.innerHTML = '';
        const image = document.createElement('img');
        image.src = imageUrl;
        image.alt = 'Pratinjau foto profil';
        photoPreview.appendChild(image);
    });

    if (removePhoto) {
        removePhoto.addEventListener('click', () => {
            removePhotoFlag.value = '1';
            photoInput.value = '';
            photoPreview.textContent = initial;
            removePhoto.hidden = true;
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });
})();
</script>
@endsection
