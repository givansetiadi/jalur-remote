@extends('layouts.site')

@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body_html), 155))
@if ($post->cover_url)
    @section('og_image', $post->cover_url)
@endif

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('posts.index') }}">Panduan</a> / <a href="{{ route('posts.index', ['kategori' => $post->category]) }}">{{ $post->category_label }}</a></p>
            <h1>{{ $post->title }}</h1>
            @if ($post->excerpt)<p class="lead">{{ $post->excerpt }}</p>@endif
            <p class="meta"><span>{{ $post->published_at?->translatedFormat('j F Y') }}</span><span>{{ $post->reading_minutes }} menit baca</span></p>
        </div>
    </section>

    <div class="wrap">
        <div class="detail">
            <article>
                @if ($post->cover_url)<img src="{{ $post->cover_url }}" alt="" class="cover">@endif
                <div class="prose">{!! $post->body_html !!}</div>
            </article>

            <aside class="side">
                @if ($product)
                    @include('partials.product-card')
                @endif
                <p style="font-size:.9rem;margin:0"><a href="{{ route('home') }}">Kembali ke roadmap 7 step</a></p>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section style="padding-bottom:40px">
                <h2>Baca juga</h2>
                <div class="posts">@each('partials.post-card', $related, 'post')</div>
            </section>
        @endif

        <div style="padding-bottom:clamp(56px,8vw,88px)">@include('partials.join')</div>
    </div>
@endsection
