@extends('layouts.site')

@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body_html), 155))
@if ($post->cover_url)
    @section('og_image', $post->cover_url)
@endif

@section('content')
    <section class="page-hero">
        <div class="wrap" style="max-width:900px">
            <nav class="crumbs"><a href="{{ route('posts.index') }}">Panduan</a><span>/</span><a href="{{ route('posts.index', ['kategori' => $post->category]) }}">{{ $post->category_label }}</a></nav>
            <h1>{{ $post->title }}</h1>
            @if ($post->excerpt)<p class="lead">{{ $post->excerpt }}</p>@endif
            <div class="meta-line">
                <span>@icon('calendar') {{ $post->published_at?->translatedFormat('j F Y') }}</span>
                <span>@icon('clock') {{ $post->reading_minutes }} menit baca</span>
            </div>
        </div>
    </section>

    <div class="wrap">
        <div class="detail">
            <article class="article">
                @if ($post->cover_url)
                    <div class="article-cover"><img src="{{ $post->cover_url }}" alt=""></div>
                @endif
                <div class="prose">{!! $post->body_html !!}</div>
            </article>

            <aside class="sticky">
                @if ($product)
                    <div class="card product">
                        <div class="product-cover">@include('partials.product-art')</div>
                        <span class="kicker">Starter kit</span>
                        <h3>{{ $product->name }}</h3>
                        @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
                        @include('partials.price')
                        <a href="{{ route('products.buy', $product) }}" class="btn btn--gold btn--block" target="_blank" rel="noopener">Dapatkan sekarang @icon('arrow-up-right')</a>
                    </div>
                @endif
                <a href="{{ route('vacancies.index') }}" class="card" style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                    <span><span class="kicker">Sudah siap?</span><b style="display:block;color:var(--ink);margin-top:4px">Lihat loker remote terbaru</b></span>
                    @icon('arrow-right')
                </a>
            </aside>
        </div>

        <div style="padding-bottom:clamp(64px,8vw,96px)">@include('partials.join')</div>

        @if ($related->isNotEmpty())
            <section style="padding-bottom:clamp(72px,9vw,112px)">
                <div class="head"><div><span class="eyebrow">Baca juga</span><h2>Panduan <em>terkait.</em></h2></div></div>
                <div class="grid grid-3">@each('partials.post-card', $related, 'post')</div>
            </section>
        @endif
    </div>
@endsection
