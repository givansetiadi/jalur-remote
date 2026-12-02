<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = trim($__env->yieldContent('title'));
    @endphp
    <title>{{ $pageTitle ? $pageTitle.' · '.$site['site_name'] : $site['site_name'].' — '.$site['tagline'] }}</title>
    <meta name="description" content="@yield('description', $site['hero_subtitle'])">
    <meta property="og:title" content="{{ $pageTitle ?: $site['site_name'] }}">
    <meta property="og:description" content="@yield('description', $site['hero_subtitle'])">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><rect width='40' height='40' rx='11' fill='%231f6f5c'/><path d='M11 28c6 0 6-16 18-16' stroke='%23f2a541' stroke-width='3.5' fill='none' stroke-linecap='round' stroke-dasharray='1 6'/><circle cx='11' cy='28' r='4' fill='%23fff'/><circle cx='29' cy='12' r='4' fill='%23f2a541'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @stack('head')
</head>
<body>
    @php
        $nav = [
            ['vacancies.*', 'vacancies.index', 'Loker Remote'],
            ['paths.*', 'paths.index', 'Jalur Belajar'],
            ['posts.*', 'posts.index', 'Belajar'],
            ['scam-check', 'scam-check', 'Cek Loker Palsu'],
        ];
    @endphp

    <div class="topbar">
        Baru mulai cari kerja remote? <a href="{{ route('products.index') }}">Lihat starter kit di lapak →</a>
    </div>

    <header class="header">
        <div class="wrap">
            <a href="{{ route('home') }}" class="logo">
                @include('partials.logo-mark')
                {{ $site['site_name'] }}
            </a>
            <nav class="nav" aria-label="Menu utama">
                @foreach ($nav as [$pattern, $route, $label])
                    <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($pattern)])>{{ $label }}</a>
                @endforeach
                <a href="{{ route('products.index') }}" class="btn btn--primary btn--sm">🛍️ Lapak</a>
            </nav>
            <details class="menu">
                <summary>Menu</summary>
                <div class="menu-panel">
                    @foreach ($nav as [$pattern, $route, $label])
                        <a href="{{ route($route) }}">{{ $label }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="btn btn--primary">🛍️ Lapak</a>
                </div>
            </details>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="wrap">
            <div>
                <a href="{{ route('home') }}" class="logo">@include('partials.logo-mark') {{ $site['site_name'] }}</a>
                <p>{{ $site['tagline'] }}. Loker yang kami bagikan sudah dicek ke sumber resmi, tapi tetap waspada: <strong>lamaran kerja yang asli tidak pernah meminta uang.</strong></p>
            </div>
            <div>
                <h4>Jelajahi</h4>
                <a href="{{ route('vacancies.index') }}">Loker Remote</a>
                <a href="{{ route('paths.index') }}">Jalur Belajar</a>
                <a href="{{ route('posts.index') }}">Artikel</a>
                <a href="{{ route('scam-check') }}">Cek Loker Palsu</a>
            </div>
            <div>
                <h4>Lapak</h4>
                <a href="{{ route('products.index') }}">Semua produk</a>
                @if ($site['lynk_url'])<a href="{{ $site['lynk_url'] }}" target="_blank" rel="noopener">Toko di lynk.id ↗</a>@endif
            </div>
            <div>
                <h4>Ikuti</h4>
                @if ($site['threads_url'])<a href="{{ $site['threads_url'] }}" target="_blank" rel="noopener">Threads ↗</a>@endif
                @if ($site['instagram_url'])<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener">Instagram ↗</a>@endif
                @if ($site['whatsapp_url'])<a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener">Saluran WhatsApp ↗</a>@endif
                @if ($site['contact_email'])<a href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a>@endif
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $site['site_name'] }}</span>
                <span>Dibuat untuk kamu yang mau kerja dari mana saja.</span>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
