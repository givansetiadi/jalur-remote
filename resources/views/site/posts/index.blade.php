@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Panduan Kerja Remote')
@section('description', 'Panduan CV, interview, freelance, dan keamanan untuk pencari kerja remote.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <h1>Panduan</h1>
            <p class="lead">Tulisan praktis untuk setiap step di roadmap, dari menyusun CV sampai menghadapi interview dengan perusahaan luar negeri.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:clamp(56px,8vw,88px)">
        <nav class="tabs" aria-label="Kategori">
            <a href="{{ route('posts.index') }}" @class(['is-active' => empty($filters['kategori'])])>Semua</a>
            @foreach (Options::POST_CATEGORIES as $key => $label)
                <a href="{{ route('posts.index', ['kategori' => $key]) }}" @class(['is-active' => ($filters['kategori'] ?? '') === $key])>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($posts->isEmpty())
            <p class="empty">Belum ada tulisan di kategori ini.</p>
        @else
            <div class="posts">@each('partials.post-card', $posts, 'post')</div>
            {{ $posts->links() }}
        @endif
    </section>
@endsection
