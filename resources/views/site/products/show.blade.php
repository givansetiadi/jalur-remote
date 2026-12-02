@extends('layouts.site')

@section('title', $product->name)
@section('description', $product->tagline ?: 'Produk dari lapak '.$site['site_name'])
@if ($product->image_url)
    @section('og_image', $product->image_url)
@endif

@section('content')
    <div class="wrap">
        <nav class="breadcrumb"><a href="{{ route('products.index') }}">Lapak</a> / {{ $product->name }}</nav>

        <div class="detail" style="padding-top:24px">
            <div>
                <div class="product-media" style="border-radius:24px;aspect-ratio:16/10;margin-bottom:28px">
                    @if ($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<span class="product-media-fallback" style="font-size:5rem" aria-hidden="true">🎒</span>@endif
                </div>
                @if ($product->badge)<span class="chip chip--sun">{{ $product->badge }}</span>@endif
                <h1 style="font-size:clamp(1.8rem,4.5vw,2.6rem);margin-top:12px">{{ $product->name }}</h1>
                @if ($product->tagline)<p style="font-size:1.12rem;color:var(--ink-soft)">{{ $product->tagline }}</p>@endif

                @if ($product->features)
                    <div class="card" style="margin:24px 0">
                        <h2 style="font-size:1.2rem">Yang kamu dapat</h2>
                        <ul class="checks">@foreach ($product->features as $f)<li>{{ $f }}</li>@endforeach</ul>
                    </div>
                @endif

                @if ($product->description)
                    <div class="prose">{!! $product->description_html !!}</div>
                @endif
            </div>

            <aside class="sticky">
                <div class="card">
                    <div class="price" style="margin-bottom:4px"><b style="font-size:2rem">{{ $product->price_label }}</b>@if ($product->compare_price_label)<s>{{ $product->compare_price_label }}</s>@endif</div>
                    <p class="muted" style="font-size:.88rem">Sekali bayar, file dikirim ke email.</p>
                    <a href="{{ route('products.buy', $product) }}" class="btn btn--primary btn--block" target="_blank" rel="noopener">Ambil di lynk.id ↗</a>
                    <ul class="checks" style="margin-top:16px;font-size:.86rem">
                        <li>Bayar QRIS, e-wallet, atau transfer</li>
                        <li>Diproses aman oleh lynk.id</li>
                        <li>File langsung bisa diunduh</li>
                    </ul>
                </div>
            </aside>
        </div>

        @if ($others->isNotEmpty())
            <section style="padding-bottom:72px">
                <h2 style="font-size:1.4rem">Produk lainnya</h2>
                <div class="grid grid-3">@each('partials.product-card', $others, 'product')</div>
            </section>
        @endif
    </div>
@endsection
