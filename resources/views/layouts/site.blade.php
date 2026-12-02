<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = trim($__env->yieldContent('title'));
        $nav = [
            ['vacancies.*', 'vacancies.index', 'Loker Remote'],
            ['paths.*', 'paths.index', 'Jalur Belajar'],
            ['posts.*', 'posts.index', 'Panduan'],
            ['scam-check', 'scam-check', 'Cek Loker Palsu'],
        ];
    @endphp
    <title>{{ $pageTitle ? $pageTitle.' · '.$site['site_name'] : $site['site_name'].' — '.$site['tagline'] }}</title>
    <meta name="description" content="@yield('description', $site['hero_subtitle'])">
    <meta name="theme-color" content="#0b1713">
    <meta property="og:site_name" content="{{ $site['site_name'] }}">
    <meta property="og:title" content="{{ $pageTitle ?: $site['site_name'] }}">
    <meta property="og:description" content="@yield('description', $site['hero_subtitle'])">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><rect width='40' height='40' rx='11' fill='%2310251e'/><path d='M11 28.5c7 0 5.5-17 18-17' stroke='%23dcc28b' stroke-width='2.4' fill='none' stroke-linecap='round' stroke-dasharray='.5 4.5'/><circle cx='11' cy='28.5' r='3' fill='%23efe9dc'/><circle cx='29' cy='11.5' r='3.6' fill='%23dcc28b'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @stack('head')
</head>
<body>
    <header class="header">
        <div class="wrap">
            <a href="{{ route('home') }}" class="logo" aria-label="{{ $site['site_name'] }} — beranda">
                @include('partials.logo-mark')
                <span class="logo-text">{{ $site['site_name'] }}</span>
            </a>
            <nav class="nav" aria-label="Menu utama">
                @foreach ($nav as [$pattern, $route, $label])
                    <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($pattern)])>{{ $label }}</a>
                @endforeach
                <a href="{{ route('products.index') }}" class="btn btn--gold">Starter Kit</a>
            </nav>
            <details class="menu">
                <summary>Menu</summary>
                <div class="menu-panel">
                    @foreach ($nav as [$pattern, $route, $label])
                        <a href="{{ route($route) }}">{{ $label }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="btn btn--gold">Starter Kit</a>
                </div>
            </details>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="wrap">
            <div class="footer-top">
                <div>
                    <a href="{{ route('home') }}" class="logo">@include('partials.logo-mark')<span class="logo-text">{{ $site['site_name'] }}</span></a>
                    <p>{{ $site['tagline'] }}. Loker yang sudah dicek, jalur belajar yang jelas, dan bahan lamaran yang siap pakai.</p>
                    <div class="footer-promise">
                        @icon('shield')
                        <div><b>Janji kami:</b> kami tidak pernah memungut biaya dari pelamar kerja, dan tidak membagikan loker yang memungut biaya.</div>
                    </div>
                </div>
                <div>
                    <h4>Jelajahi</h4>
                    <a href="{{ route('vacancies.index') }}">Loker Remote</a>
                    <a href="{{ route('paths.index') }}">Jalur Belajar</a>
                    <a href="{{ route('posts.index') }}">Panduan</a>
                    <a href="{{ route('scam-check') }}">Cek Loker Palsu</a>
                </div>
                <div>
                    <h4>Starter Kit</h4>
                    <a href="{{ route('products.index') }}">Semua produk</a>
                    @if ($site['lynk_url'])<a href="{{ $site['lynk_url'] }}" target="_blank" rel="noopener">Toko di lynk.id ↗</a>@endif
                </div>
                <div>
                    <h4>Terhubung</h4>
                    @if ($site['threads_url'])<a href="{{ $site['threads_url'] }}" target="_blank" rel="noopener">Threads ↗</a>@endif
                    @if ($site['instagram_url'])<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener">Instagram ↗</a>@endif
                    @if ($site['whatsapp_url'])<a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener">Saluran WhatsApp ↗</a>@endif
                    @if ($site['contact_email'])<a href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a>@endif
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $site['site_name'] }}. Hak cipta dilindungi.</span>
                <span>Pembayaran produk diproses oleh lynk.id</span>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
