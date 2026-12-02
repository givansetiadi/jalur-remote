@extends('layouts.site')

@section('title', $product->name)
@section('description', $product->tagline ?: 'Starter kit dari '.$site['site_name'])
@if ($product->image_url)
    @section('og_image', $product->image_url)
@endif

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('products.index') }}">Starter kit</a>@if ($product->roadmap_step) / <a href="{{ route('home') }}#step-{{ $product->roadmap_step }}">untuk Step {{ str_pad($product->roadmap_step, 2, '0', STR_PAD_LEFT) }}</a>@endif</p>
            <h1>{{ $product->name }}</h1>
            @if ($product->tagline)<p class="lead">{{ $product->tagline }}</p>@endif
            @if ($product->data_date)<p class="data-date">Data digenerate {{ $product->data_date->translatedFormat('j F Y') }}</p>@endif
        </div>
    </section>

    <div class="wrap">
        <div class="detail">
            <div>
                @if ($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="cover">@endif
                @if ($product->features)
                    <h2>Isi paket</h2>
                    <ul class="list" style="font-size:1rem;gap:8px;margin-bottom:32px">@foreach ($product->features as $f)<li>{{ $f }}</li>@endforeach</ul>
                @endif
                @if ($product->description)
                    <div class="prose">{!! $product->description_html !!}</div>
                @endif
            </div>

            <aside class="side">
                <div class="box">
                    @include('partials.price')
                    <p class="muted" style="font-size:.88rem;margin:8px 0 14px">Sekali bayar. File dikirim ke email.</p>
                    <a href="{{ route('products.buy', $product) }}" class="btn btn--blue btn--block" target="_blank" rel="noopener">{{ $product->price > 0 ? 'Beli di lynk.id' : 'Ambil gratis di lynk.id' }} ↗</a>
                    <ul class="list" style="margin-top:14px;font-size:.86rem">
                        <li>Bayar dengan QRIS, e-wallet, atau transfer</li>
                        <li>Diproses oleh lynk.id</li>
                    </ul>
                </div>
            </aside>
        </div>

        @if ($others->isNotEmpty())
            <section style="padding-bottom:clamp(56px,8vw,88px)">
                <h2>Produk lain</h2>
                <div class="products">@each('partials.product-card', $others, 'product')</div>
            </section>
        @endif
    </div>
@endsection
