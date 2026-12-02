<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · {{ $site['site_name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
    <div class="shell">
        <aside class="side">
            <a href="{{ route('admin.dashboard') }}" class="brand">@include('partials.logo-mark') {{ $site['site_name'] }}</a>
            <nav>
                <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])>📊 Ringkasan</a>
                <a href="{{ route('admin.roadmap.index') }}" @class(['is-active' => request()->routeIs('admin.roadmap.*')])>🗺️ Roadmap</a>
                <a href="{{ route('admin.vacancies.index') }}" @class(['is-active' => request()->routeIs('admin.vacancies.*')])>💼 Loker</a>
                <a href="{{ route('admin.posts.index') }}" @class(['is-active' => request()->routeIs('admin.posts.*')])>📝 Artikel</a>
                <a href="{{ route('admin.paths.index') }}" @class(['is-active' => request()->routeIs('admin.paths.*')])>🧭 Jalur Belajar</a>
                <a href="{{ route('admin.products.index') }}" @class(['is-active' => request()->routeIs('admin.products.*')])>🛍️ Produk Lapak</a>
                <a href="{{ route('admin.testimonials.index') }}" @class(['is-active' => request()->routeIs('admin.testimonials.*')])>💬 Testimoni</a>
                <a href="{{ route('admin.subscribers.index') }}" @class(['is-active' => request()->routeIs('admin.subscribers.*')])>📬 Pelanggan</a>
                <a href="{{ route('admin.settings.edit') }}" @class(['is-active' => request()->routeIs('admin.settings.*')])>⚙️ Pengaturan</a>
                <div class="sep"></div>
                <a href="{{ route('home') }}" target="_blank">↗ Lihat situs</a>
                <form method="post" action="{{ route('admin.logout') }}">@csrf<button>⎋ Keluar</button></form>
            </nav>
        </aside>
        <main class="main">
            @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="errors">Ada isian yang perlu diperbaiki. Cek kolom bertanda merah.</div>@endif
            @yield('content')
        </main>
    </div>
</body>
</html>
