<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = trim($__env->yieldContent('title'));
        $nav = [
            ['home', 'home', 'Roadmap'],
            ['paths.*', 'paths.index', 'Profesi'],
            ['vacancies.*', 'vacancies.index', 'Loker'],
            ['posts.*', 'posts.index', 'Panduan'],
            ['scam-check', 'scam-check', 'Cek loker palsu'],
            ['review-cv', 'review-cv', 'Review CV'],
        ];
    @endphp
    <title>{{ $pageTitle ? $pageTitle.' · '.$site['site_name'] : $site['site_name'].' · '.$site['tagline'] }}</title>
    <meta name="description" content="@yield('description', $site['hero_subtitle'])">
    <meta name="theme-color" content="#f6f5f1">
    <meta property="og:site_name" content="{{ $site['site_name'] }}">
    <meta property="og:title" content="{{ $pageTitle ?: $site['site_name'] }}">
    <meta property="og:description" content="@yield('description', $site['hero_subtitle'])">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icon-512.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @stack('head')
</head>
<body>
    <header class="header">
        <div class="wrap">
            <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" width="640" height="127"></a>
            <nav class="nav" aria-label="Menu utama">
                @foreach ($nav as [$pattern, $route, $label])
                    <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($pattern)])>{{ $label }}</a>
                @endforeach
                <a href="{{ route('products.index') }}" class="treasure"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v9H5v-9M7.5 8a2.5 2.5 0 0 1 0-5C10 3 12 8 12 8s2-5 4.5-5a2.5 2.5 0 0 1 0 5"/></svg><span>Starter kit</span></a>
            </nav>
            <a href="{{ route('products.index') }}" class="treasure treasure--m"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v9H5v-9M7.5 8a2.5 2.5 0 0 1 0-5C10 3 12 8 12 8s2-5 4.5-5a2.5 2.5 0 0 1 0 5"/></svg><span>Starter kit</span></a>
            <details class="menu">
                <summary>Menu</summary>
                <div class="menu-panel">
                    @foreach ($nav as [$pattern, $route, $label])
                        <a href="{{ route($route) }}">{{ $label }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="treasure"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v9H5v-9M7.5 8a2.5 2.5 0 0 1 0-5C10 3 12 8 12 8s2-5 4.5-5a2.5 2.5 0 0 1 0 5"/></svg><span>Starter kit</span></a>
                </div>
            </details>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="wrap">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="logo" style="margin-bottom:10px"><img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" width="640" height="127"></a>
                    <p>{{ $site['tagline'] }}. Kami tidak memungut biaya apa pun dari pelamar, dan tidak menayangkan loker yang memungut biaya.</p>
                </div>
                <div>
                    <h4>Situs</h4>
                    <a href="{{ route('vacancies.index') }}">Tempat cari kerja</a>
                    <a href="{{ route('home') }}">Roadmap 7 step</a>
                    <a href="{{ route('paths.index') }}">Profesi remote</a>
                    <a href="{{ route('posts.index') }}">Panduan</a>
                    <a href="{{ route('scam-check') }}">Cek loker palsu</a>
                    <a href="{{ route('review-cv') }}">Review CV</a>
                </div>
                <div>
                    <h4>Starter kit</h4>
                    <a href="{{ route('products.index') }}">Semua produk</a>
                    @if ($site['lynk_url'])<a href="{{ $site['lynk_url'] }}" target="_blank" rel="noopener">Toko lynk.id ↗</a>@endif
                </div>
                <div>
                    <h4>Kontak</h4>
                    @if ($site['threads_url'])<a href="{{ $site['threads_url'] }}" target="_blank" rel="noopener">Threads ↗</a>@endif
                    @if ($site['instagram_url'])<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener">Instagram ↗</a>@endif
                    @if ($site['whatsapp_url'])<a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener">Saluran WhatsApp ↗</a>@endif
                    @if ($site['contact_email'])<a href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a>@endif
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $site['site_name'] }}</span>
                <span>Pembayaran produk lewat lynk.id</span>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
