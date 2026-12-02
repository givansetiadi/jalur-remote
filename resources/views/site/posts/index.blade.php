@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Panduan Kerja Remote')
@section('description', 'Panduan CV, interview, freelance, dan keamanan untuk pencari kerja remote.')

@php
    // Tulisan terbaru tampil besar di halaman pertama tanpa filter.
    $showFeatured = $posts->onFirstPage() && empty($filters['kategori']) && empty($filters['q']) && $posts->count() > 1;
    $featured = $showFeatured ? $posts->first() : null;
    $rest = $showFeatured ? $posts->slice(1) : $posts;
@endphp

@section('content')
    <section class="guide-head">
        <div class="wrap">
            <h1>Panduan kerja remote</h1>
            <p class="lead">Tulisan praktis untuk setiap step di roadmap, dari menyusun CV sampai menghadapi interview dengan perusahaan luar negeri.</p>
            <form class="guide-search" method="get" action="{{ route('posts.index') }}" role="search">
                @if (! empty($filters['kategori']))<input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">@endif
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari panduan, misalnya: CV, interview" aria-label="Cari panduan">
                <button class="btn">Cari</button>
            </form>
        </div>
    </section>

    <section class="wrap guide-body">
        <nav class="chips" aria-label="Kategori">
            <a href="{{ route('posts.index', array_filter(['q' => $filters['q'] ?? null])) }}" @class(['chip', 'is-active' => empty($filters['kategori'])])>Semua</a>
            @foreach (Options::POST_CATEGORIES as $key => $label)
                <a href="{{ route('posts.index', array_filter(['kategori' => $key, 'q' => $filters['q'] ?? null])) }}" @class(['chip', 'is-active' => ($filters['kategori'] ?? '') === $key])>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($posts->isEmpty())
            <p class="empty">Belum ada tulisan yang cocok. <a href="{{ route('posts.index') }}">Lihat semua panduan</a></p>
        @else
            @if ($featured)
                <a href="{{ route('posts.show', $featured) }}" class="post-feature" style="{{ $featured->category_vars }}">
                    <div>
                        <span class="cat-chip">{{ $featured->category_label }}</span>
                        <span class="post-feature-new">Terbaru</span>
                    </div>
                    <h2>{{ $featured->title }}</h2>
                    @if ($featured->excerpt)<p>{{ $featured->excerpt }}</p>@endif
                    <span class="post-card-meta">{{ $featured->published_at?->translatedFormat('j F Y') }}<span aria-hidden="true">·</span>{{ $featured->reading_minutes }} menit baca</span>
                    <span class="post-feature-go">Baca panduan →</span>
                </a>
            @endif

            @if ($rest->isNotEmpty())
                <div class="post-grid">@each('partials.post-card', $rest, 'post')</div>
            @endif
            {{ $posts->links() }}
        @endif
    </section>
@endsection
