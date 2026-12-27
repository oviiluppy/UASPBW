<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Telur Kampung</title>
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('telur-kampung-theme') === 'dark' ? 'dark' : 'light';
        } catch (error) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Inter, sans-serif; color: #0f172a; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 24px;
            background:
                radial-gradient(circle at 0 0, #b9d4fb, transparent 40%),
                radial-gradient(circle at 100% 10%, #c4e8e8, transparent 45%),
                radial-gradient(circle at 100% 100%, #f6e6bd, transparent 40%),
                #e8f0fd;
        }
        .kartu {
            display: grid; grid-template-columns: 1fr 1fr; width: 100%; max-width: 716px;
            background: rgba(255,255,255,.72); border: 1px solid #fff; border-radius: 18px;
            overflow: hidden; box-shadow: 0 20px 50px rgba(30,58,110,.12);
        }
        .kiri { padding: 32px; display: flex; flex-direction: column; align-items: center; text-align: center; background: rgba(255,255,255,.55); }
        .kanan { padding: 32px; border-left: 1px solid #e8eef7; }
        .merek { align-self: flex-start; display: flex; align-items: center; gap: 9px; font-weight: 700; font-size: 15px; }
        .logo { width: 28px; height: 28px; border-radius: 8px; background: #2563eb; display: grid; place-items: center; overflow: hidden; }
        .logo img { width: 100%; height: 100%; object-fit: cover; }
        .logo span { width: 11px; height: 14px; background: #fff; border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%; }
        .ayam { width: 170px; height: 170px; object-fit: contain; margin: 30px 0 20px; }
        h2 { font-size: 19px; line-height: 1.35; margin-bottom: 10px; }
        .ket { font-size: 12px; line-height: 1.5; color: #475569; margin-bottom: 12px; }
        .kelompok, .universitas { font-size: 10px; color: #2563eb; line-height: 1.5; }
        .kelompok { margin-top: 18px; }
        .universitas { margin-top: 2px; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .sub { font-size: 12px; color: #475569; margin-bottom: 22px; }
        .isian { position: relative; margin-bottom: 14px; }
        .label-isian { display: block; margin: 0 8px 6px; font-size: 12px; font-weight: 600; }
        .isian input {
            width: 100%; height: 40px; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 0 44px 0 18px; font: inherit; font-size: 12px; background: #fff;
        }
        .isian input:focus { outline: 2px solid #2563eb; outline-offset: 1px; }
        .lihat { position: absolute; right: 12px; top: 28px; width: 24px; height: 24px; display: grid; place-items: center; border: 0; background: none; cursor: pointer; color: #64748b; }
        .salah { color: #dc2626; font-size: 11px; margin: 4px 8px 0; }
        .gagal { padding: 10px 12px; margin-bottom: 14px; border: 1px solid #fecaca; border-radius: 10px; background: #fef2f2; color: #b91c1c; font-size: 12px; line-height: 1.5; }
        .berhasil { padding: 10px 12px; margin-bottom: 14px; border: 1px solid #bbf7d0; border-radius: 10px; background: #f0fdf4; color: #166534; font-size: 12px; line-height: 1.5; }
        .opsi { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 12px; margin: 4px 0 16px; }
        a { color: #2563eb; text-decoration: none; font-weight: 600; }
        .masuk { width: 100%; height: 40px; border: 0; border-radius: 20px; background: #2563eb; color: #fff; font: 700 13px Inter, sans-serif; cursor: pointer; }
        .masuk:hover { background: #1d4ed8; }
        .hak { text-align: center; font-size: 10px; color: #64748b; margin-top: 16px; }
        .theme-login { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 40px; padding: 0 13px; margin: 0 0 22px auto; border: 1px solid rgba(148,163,184,.35); border-radius: 12px; background: rgba(255,255,255,.62); color: #0f172a; font: 600 14px Inter,sans-serif; cursor: pointer; backdrop-filter: blur(14px); }
        html[data-theme="dark"] body { color: #e7edf7; background: radial-gradient(circle at 0 0, #18304e, transparent 40%), radial-gradient(circle at 100% 10%, #12383a, transparent 45%), radial-gradient(circle at 100% 100%, #342c1e, transparent 40%), #0b1220; }
        html[data-theme="dark"] .kartu { background: rgba(20,31,49,.76); border-color: rgba(203,213,225,.16); box-shadow: 0 20px 50px rgba(0,0,0,.24); backdrop-filter: blur(18px); }
        html[data-theme="dark"] .kiri { background: rgba(30,41,59,.55); }
        html[data-theme="dark"] .kanan { border-color: rgba(203,213,225,.14); }
        html[data-theme="dark"] .ket, html[data-theme="dark"] .sub, html[data-theme="dark"] .hak { color: #a7b3c7; }
        html[data-theme="dark"] .isian input { background: rgba(11,18,32,.58); border-color: rgba(173,190,218,.28); color: #e7edf7; }
        html[data-theme="dark"] .isian input::placeholder { color: #8795aa; }
        html[data-theme="dark"] .gagal { background: rgba(127,29,29,.2); border-color: rgba(248,113,113,.35); color: #fecaca; }
        html[data-theme="dark"] .berhasil { background: rgba(20,83,45,.2); border-color: rgba(74,222,128,.3); color: #bbf7d0; }
        html[data-theme="dark"] .theme-login { background: rgba(20,31,49,.76); border-color: rgba(203,213,225,.16); color: #e7edf7; }
        @media (max-width: 680px) {
            .kartu { grid-template-columns: 1fr; max-width: 380px; }
            .kanan { border-left: 0; }
        }
    </style>
</head>
<body>
<main class="kartu">
    <section class="kiri">
        <div class="merek"><div class="logo">@if ($logoUsaha)<img src="{{ asset('storage/' . $logoUsaha) }}" alt="Logo usaha">@else<span></span>@endif</div>Telur Kampung</div>
        <img class="ayam" src="{{ asset('images/ayam.svg') }}" alt="Ayam kampung">
        <h2>Kelola stok, harga, dan penjualan telur dalam satu tempat.</h2>
        <p class="ket">Sistem informasi untuk usaha peternakan telur ayam kampung.</p>
        <p class="kelompok">Kelompok 4 Pemrograman Berbasis Web</p>
        <p class="universitas">Universitas Subang</p>
    </section>

    <section class="kanan">
        <button type="button" class="theme-login" id="themeLogin" aria-label="Ubah ke mode gelap"><span aria-hidden="true">☾</span><span>Gelap</span></button>
        <h1>Selamat datang</h1>
        <p class="sub">Masuk dengan akun Anda untuk melanjutkan.</p>

        <form method="post" action="{{ route('login') }}">
            @csrf
            @if (session('status'))
                <div class="berhasil" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->has('login'))
                <div class="gagal" role="alert">{{ $errors->first('login') }}</div>
            @endif
            <div class="isian">
                <label class="label-isian" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="username" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @if ($errors->has('email')) aria-describedby="email-error" @endif required autofocus>
                @error('email')<div class="salah" id="email-error">{{ $message }}</div>@enderror
            </div>

            <div class="isian">
                <label class="label-isian" for="password">Kata sandi</label>
                <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @if ($errors->has('password')) aria-describedby="password-error" @endif required>
                <button type="button" class="lihat" id="mata" aria-label="Tampilkan password">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                        <line id="coret" x1="3" y1="3" x2="21" y2="21" style="display:none"/>
                    </svg>
                </button>
                @error('password')<div class="salah" id="password-error">{{ $message }}</div>@enderror
            </div>

            <div class="opsi">
                <label><input type="checkbox" name="ingat" value="1" @checked(old('ingat'))> Ingat saya</label>
                <a class="lupa" href="{{ route('password.request') }}">Lupa password?</a>
            </div>

            <button type="submit" class="masuk">Masuk</button>
        </form>

        <p class="hak">© {{ date('Y') }} Telur Kampung</p>
    </section>
</main>

<script>
document.getElementById('mata').addEventListener('click', function () {
    const input = document.getElementById('password');
    const lihat = input.type === 'password';

    input.type = lihat ? 'text' : 'password';
    document.getElementById('coret').style.display = lihat ? '' : 'none';
    this.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
});

document.getElementById('themeLogin').addEventListener('click', function () {
    const gelap = document.documentElement.dataset.theme !== 'dark';
    const tema = gelap ? 'dark' : 'light';
    document.documentElement.dataset.theme = tema;
    try {
        localStorage.setItem('telur-kampung-theme', tema);
    } catch (error) {
        // Tema tetap berubah untuk halaman ini walaupun penyimpanan browser tidak tersedia.
    }
    this.querySelector('span:last-child').textContent = gelap ? 'Terang' : 'Gelap';
    this.querySelector('span:first-child').textContent = gelap ? '☀' : '☾';
    this.setAttribute('aria-label', gelap ? 'Ubah ke mode terang' : 'Ubah ke mode gelap');
});

if (document.documentElement.dataset.theme === 'dark') {
    const tombolTema = document.getElementById('themeLogin');
    tombolTema.querySelector('span:last-child').textContent = 'Terang';
    tombolTema.querySelector('span:first-child').textContent = '☀';
    tombolTema.setAttribute('aria-label', 'Ubah ke mode terang');
}
</script>
</body>
</html>