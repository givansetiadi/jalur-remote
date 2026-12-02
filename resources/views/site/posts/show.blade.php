@extends('layouts.site')

@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body_html), 155))
@if ($post->cover_url)
    @section('og_image', $post->cover_url)
@endif

@section('content')
    <article class="article" style="{{ $post->category_vars }}">
        <header class="article-head">
            <div class="wrap">
                <p class="crumbs"><a href="{{ route('posts.index') }}">Panduan</a> / <a href="{{ route('posts.index', ['kategori' => $post->category]) }}">{{ $post->category_label }}</a></p>
                <span class="cat-chip">{{ $post->category_label }}</span>
                <h1>{{ $post->title }}</h1>
                @if ($post->excerpt)<p class="lead">{{ $post->excerpt }}</p>@endif
                <p class="article-meta">
                    <span class="article-author"><img src="{{ asset('favicon-32.png') }}" alt="" width="28" height="28">{{ $site['site_name'] }}</span>
                    <span>{{ $post->published_at?->translatedFormat('j F Y') }}</span>
                    <span>{{ $post->reading_minutes }} menit baca</span>
                </p>
            </div>
        </header>

        <div class="wrap article-body">
            <div class="article-main">
                @if ($post->cover_url)<img src="{{ $post->cover_url }}" alt="" class="article-cover">@endif
                <div class="prose">{!! $post->body_html !!}</div>

                <div class="article-end">
                    <p>Lanjutkan langkahmu di roadmap 7 step menjadi remote worker.</p>
                    <a href="{{ route('home') }}" class="btn">Buka roadmap</a>
                </div>
            </div>

            <aside class="side">
                @if ($product)
                    <div>
                        <p class="pd-side-label">Bantu kamu lebih cepat</p>
                        @include('partials.product-card')
                    </div>
                @endif
                <a href="{{ route('posts.index') }}" class="pd-link" style="--c:var(--blue)">← Semua panduan</a>
            </aside>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="article-related">
            <div class="wrap">
                <h2>Baca juga</h2>
                <div class="post-grid">@each('partials.post-card', $related, 'post')</div>
            </div>
        </section>
    @endif
@endsection
