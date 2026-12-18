<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Telur Kampung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="login">
    <div class="l">
        <div class="nama">Telur Kampung</div>
        <div>
            <img src="{{ asset('images/ayam.svg') }}" alt="">
            <h2>Kelola stok, harga, dan penjualan telur dalam satu tempat.</h2>
            <p>Sistem informasi untuk usaha peternakan telur ayam kampung.</p>
        </div>
        <small>Kelompok 4 · Pemrograman Berbasis Web</small>
    </div>

    <div class="r">
        <div class="box">
            <h1>Selamat datang</h1>
            <p class="sub">Masuk dengan akun Anda</p>
            <form method="post" action="{{ route('login') }}">
                @csrf
                <div class="f">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')<div class="err-t">{{ $message }}</div>@enderror
                </div>
                <div class="f">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')<div class="err-t">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn full">Masuk</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>