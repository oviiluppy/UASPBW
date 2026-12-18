<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Telur Kampung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@php
    $user = auth()->user();
    $pemilik = $user->isPemilik();

    // Inisial avatar: dua kata => huruf depan tiap kata (Pemilik Usaha = PU).
    // Satu kata => huruf pertama + konsonan berikutnya (Pemasaran = PM).
    $kata = preg_split('/\s+/', trim($user->name));
    if (count($kata) > 1) {
        $inisial = mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1));
    } else {
        $sisa = preg_replace('/[^bcdfghjklmnpqrstvwxyz]/i', '', mb_substr($kata[0], 1));
        $inisial = mb_strtoupper(mb_substr($kata[0], 0, 1) . (mb_substr($sisa, 0, 1) ?: mb_substr($kata[0], 1, 1)));
    }

    // Ikon (gaya garis, 24x24)
    $ikon = [
        'dashboard'  => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'persediaan' => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'harga'      => '<path d="M3 12V3h9l9 9-9 9z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
        'pelanggan'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6M17 4.5a3.5 3.5 0 010 7M21.5 20c0-2.5-1.5-4.5-4-5.5"/>',
        'transaksi'  => '<path d="M3 4h3l2 11h10l2-8H7"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>',
        'promosi'    => '<path d="M3 10v4l12 5V5z"/><path d="M15 9c3 1 3 5 0 6M6 14l1 6h3l-1-5"/>',
        'laporan'    => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/>',
        'lainnya'    => '<circle cx="5" cy="12" r="1.3"/><circle cx="12" cy="12" r="1.3"/><circle cx="19" cy="12" r="1.3"/>',
        'keluar'     => '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>',
    ];
    $svg = fn ($k, $u = 20) => '<svg width="'.$u.'" height="'.$u.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ikon[$k].'</svg>';

    // [rute, nama, pola aktif, kunci ikon, khusus pemilik?]
    $semua = [
        ['dashboard',        'Dashboard',   'dashboard',   'dashboard',  false],
        ['persediaan.index', 'Persediaan',  'persediaan.*','persediaan', true],
        ['harga.index',      'Harga',       'harga.*',     'harga',      true],
        ['pelanggan.index',  'Pelanggan',   'pelanggan.*', 'pelanggan',  false],
        ['transaksi.index',  'Transaksi',   'transaksi.*', 'transaksi',  false],
        ['promosi.index',    'Teks Promosi','promosi.*',   'promosi',    false],
        ['laporan.index',    'Laporan',     'laporan.*',   'laporan',    true],
    ];
    $menu = collect($semua)->reject(fn ($m) => $m[4] && ! $pemilik)->values();

    // Navigasi bawah (ponsel): pemilik punya 4 menu utama + "Lainnya"; pemasaran 5 menu langsung.
    if ($pemilik) {
        $utama  = $menu->filter(fn ($m) => in_array($m[0], ['dashboard', 'persediaan.index', 'transaksi.index', 'promosi.index']))->values();
        $lainnya = $menu->reject(fn ($m) => in_array($m[0], ['dashboard', 'persediaan.index', 'transaksi.index', 'promosi.index']))->values();
    } else {
        $utama = $menu;
        $lainnya = collect();
    }
    $lainnyaAktif = $lainnya->contains(fn ($m) => request()->routeIs($m[2]));
@endphp

{{-- Bilah atas (ponsel) --}}
<header class="mtop">
    <div class="brand"><i></i>Telur Kampung</div>
    <details class="um">
        <summary aria-label="Menu pengguna"><span class="av">{{ $inisial }}</span></summary>
        <div class="drop">
            <small>{{ $user->name }}</small>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
        </div>
    </details>
</header>

<div class="app">
    <aside class="side">
        <div class="brand"><i></i>Telur Kampung</div>
        <nav class="nav">
            @foreach ($menu as [$rute, $nama, $pola, $k])
                <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'on' : '' }}">{!! $svg($k) !!}{{ $nama }}</a>
            @endforeach
        </nav>
        <img class="maskot" src="{{ asset('images/ayam.svg') }}" alt="">
    </aside>

    <main class="main">
        <div class="top">
            <div>
                <h1>@yield('title')</h1>
                <p>@yield('subtitle')</p>
            </div>

            {{-- Kartu pengguna + tombol Keluar (desktop) --}}
            <div class="user">
                <span class="av">{{ $inisial }}</span>
                <div class="who">
                    <b>{{ $user->name }}</b>
                    <span>{{ now()->translatedFormat('l, j F Y') }}</span>
                </div>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-keluar">{!! $svg('keluar', 18) !!}Keluar</button>
                </form>
            </div>
        </div>

        @if (session('ok'))<div class="alert ok" role="status">{{ session('ok') }}</div>@endif
        @if ($errors->has('pesan'))<div class="alert err" role="alert">{{ $errors->first('pesan') }}</div>@endif

        @yield('content')
    </main>
</div>

{{-- Navigasi bawah (ponsel) --}}
<nav class="bnav" aria-label="Menu utama">
    @foreach ($utama as [$rute, $nama, $pola, $k])
        <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'on' : '' }}">{!! $svg($k, 24) !!}<span>{{ $nama }}</span></a>
    @endforeach
    @if ($lainnya->isNotEmpty())
        <button type="button" id="btnLainnya" class="{{ $lainnyaAktif ? 'on' : '' }}">{!! $svg('lainnya', 24) !!}<span>Lainnya</span></button>
    @endif
</nav>

@if ($lainnya->isNotEmpty())
    <div class="sheet" id="sheet">
        <div class="in">
            @foreach ($lainnya as [$rute, $nama, $pola, $k])
                <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'on' : '' }}">{!! $svg($k, 22) !!}{{ $nama }}</a>
            @endforeach
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="keluar">{!! $svg('keluar', 22) !!}Keluar</button></form>
        </div>
    </div>
@endif

<script>
(function () {
    var tombol = document.getElementById('btnLainnya');
    var sheet = document.getElementById('sheet');
    if (tombol && sheet) {
        tombol.addEventListener('click', function () { sheet.classList.toggle('open'); });
        sheet.addEventListener('click', function (e) { if (e.target === sheet) sheet.classList.remove('open'); });
    }
    // Tutup menu avatar saat klik di luar
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.um[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
    });
})();
</script>
</body>
</html>