<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $token ? 'Atur Kata Sandi Baru' : 'Lupa Password' }} - Telur Kampung</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh; display: grid; place-items: center; padding: 24px;
            color: #0f172a; font-family: Inter, sans-serif;
            background:
                radial-gradient(circle at 0 0, #b9d4fb, transparent 40%),
                radial-gradient(circle at 100% 10%, #c4e8e8, transparent 45%),
                radial-gradient(circle at 100% 100%, #f6e6bd, transparent 40%),
                #e8f0fd;
        }
        .kartu {
            width: 100%; max-width: 430px; padding: 30px;
            background: rgba(255,255,255,.78); border: 1px solid #fff; border-radius: 18px;
            box-shadow: 0 20px 50px rgba(30,58,110,.12);
        }
        .merek { display: flex; align-items: center; gap: 9px; margin-bottom: 28px; font-size: 14px; font-weight: 700; }
        .logo { width: 28px; height: 28px; display: grid; place-items: center; border-radius: 8px; background: #2563eb; overflow: hidden; }
        .logo img { width: 100%; height: 100%; object-fit: cover; }
        .logo span { width: 11px; height: 14px; border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%; background: #fff; }
        h1 { margin-bottom: 8px; font-size: 21px; }
        .sub { margin-bottom: 22px; color: #475569; font-size: 13px; line-height: 1.6; }
        .info, .status { margin-bottom: 16px; padding: 12px; border-radius: 10px; font-size: 12px; line-height: 1.6; }
        .info { border: 1px solid #dbeafe; background: #eff6ff; color: #1e40af; }
        .status { border: 1px solid #bbf7d0; background: #f0fdf4; color: #166534; }
        .isian { margin-bottom: 16px; }
        label { display: block; margin: 0 8px 6px; font-size: 12px; font-weight: 600; }
        input {
            width: 100%; height: 42px; padding: 0 16px; border: 1px solid #e2e8f0;
            border-radius: 21px; background: #fff; font: inherit; font-size: 13px;
        }
        input:focus { outline: 2px solid #2563eb; outline-offset: 1px; }
        .error { margin: 5px 8px 0; color: #dc2626; font-size: 11px; }
        .aksi { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 22px; }
        .kembali { color: #2563eb; font-size: 12px; font-weight: 600; text-decoration: none; }
        .tombol { min-height: 40px; padding: 0 18px; border: 0; border-radius: 20px; background: #2563eb; color: #fff; font: 700 12px Inter, sans-serif; cursor: pointer; }
        .tombol:hover { background: #1d4ed8; }
        .hak { margin-top: 22px; color: #64748b; font-size: 10px; text-align: center; }
        @media (max-width: 480px) { .kartu { padding: 24px; } }
    </style>
</head>
<body>
<main class="kartu">
    <div class="merek"><div class="logo">@if ($logoUsaha)<img src="{{ asset('storage/' . $logoUsaha) }}" alt="Logo usaha">@else<span></span>@endif</div>Telur Kampung</div>
    <h1>{{ $token ? 'Atur Kata Sandi Baru' : 'Lupa Kata Sandi?' }}</h1>
    <p class="sub">
        @if ($token)
            Masukkan kata sandi baru untuk akun admin Anda.
        @else
            Fitur ini khusus untuk admin. Masukkan email admin terdaftar untuk menerima tautan reset kata sandi.
        @endif
    </p>

    @if (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif

    @if ($token)
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ old('email', $email) }}">
            <div class="isian">
                <label for="password">Kata sandi baru</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required autofocus>
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="isian">
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
            </div>
            @error('email')<div class="error" role="alert">{{ $message }}</div>@enderror
            <div class="aksi">
                <a class="kembali" href="{{ route('login') }}">Kembali ke login</a>
                <button class="tombol" type="submit">Simpan Kata Sandi</button>
            </div>
        </form>
    @else
        <form method="post" action="{{ route('password.email') }}">
            @csrf
            <div class="isian">
                <label for="email">Email admin</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                @error('email')<div class="error" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="aksi">
                <a class="kembali" href="{{ route('login') }}">Kembali ke login</a>
                <button class="tombol" type="submit">Kirim Tautan Reset</button>
            </div>
        </form>
    @endif

    <p class="hak">© {{ date('Y') }} Telur Kampung</p>
</main>
</body>
</html>
