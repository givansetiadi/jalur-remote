@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Panduan Kerja Remote')
@section('description', 'Panduan, tips CV, interview, freelance, dan cerita seputar kerja remote dalam bahasa Indonesia.')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="eyebrow">Panduan</span>
            <h1>Pengetahuan yang membuatmu <em>selangkah lebih siap.</em></h1>
            <p class="lead">Tulisan praktis yang bisa langsung diterapkan, dari menyusun CV sampai menghadapi interview dengan perusahaan luar negeri.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:clamp(72px,9vw,112px)">
        <nav class="tabs" aria-label="Kategori">
            <a href="{{ route('posts.index') }}" @class(['is-active' => empty($filters['kategori'])])>Semua</a>
            @foreach (Options::POST_CATEGORIES as $key => $label)
                <a href="{{ route('posts.index', ['kategori' => $key]) }}" @class(['is-active' => ($filters['kategori'] ?? '') === $key])>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($posts->isEmpty())
            <div class="empty">@icon('book')Belum ada tulisan di kategori ini.</div>
        @else
            <div class="grid grid-3">@each('partials.post-card', $posts, 'post')</div>
            {{ $posts->links() }}
        @endif
    </section>
@endsection
