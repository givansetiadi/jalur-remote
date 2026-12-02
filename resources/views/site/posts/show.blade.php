@extends('layouts.site')

@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body_html), 155))
@if ($post->cover_url)
    @section('og_image', $post->cover_url)
@endif

@section('content')
    <div class="wrap">
        <nav class="breadcrumb"><a href="{{ route('posts.index') }}">Belajar</a> / <a href="{{ route('posts.index', ['kategori' => $post->category]) }}">{{ $post->category_label }}</a></nav>

        <div class="detail" style="padding-top:20px">
            <article class="article">
                <span class="chip chip--brand">{{ $post->category_label }}</span>
                <h1 style="font-size:clamp(1.8rem,4.5vw,2.8rem);margin-top:14px">{{ $post->title }}</h1>
                <div class="article-meta">
                    <span>{{ $post->published_at?->translatedFormat('j F Y') }}</span> · <span>{{ $post->reading_minutes }} menit baca</span>
                </div>
                @if ($post->cover_url)
                    <div class="article-cover"><img src="{{ $post->cover_url }}" alt=""></div>
                @else
                    <div style="height:24px"></div>
                @endif
                <div class="prose">{!! $post->body_html !!}</div>

                <div style="margin-top:48px">@include('partials.join')</div>
            </article>

            <aside class="sticky">
                @if ($product)
                    <div class="card product">
                        <span class="eyebrow">Dari lapak</span>
                        <h3>{{ $product->name }}</h3>
                        @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
                        @if ($product->features)
                            <ul class="checks">@foreach (array_slice($product->features, 0, 4) as $f)<li>{{ $f }}</li>@endforeach</ul>
                        @endif
                        <div class="price"><b>{{ $product->price_label }}</b>@if ($product->compare_price_label)<s>{{ $product->compare_price_label }}</s>@endif</div>
                        <a href="{{ route('products.buy', $product) }}" class="btn btn--primary btn--block" target="_blank" rel="noopener">Ambil di lynk.id ↗</a>
                    </div>
                @endif
                <a href="{{ route('vacancies.index') }}" class="card" style="display:block">
                    <span class="eyebrow">Sudah siap?</span>
                    <h3 style="margin:0">Lihat loker remote terbaru →</h3>
                </a>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section style="padding-bottom:72px">
                <h2 style="font-size:1.4rem">Baca juga</h2>
                <div class="grid grid-3">@each('partials.post-card', $related, 'post')</div>
            </section>
        @endif
    </div>
@endsection
