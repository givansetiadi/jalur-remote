@extends('layouts.site')

@section('title', $product->name)
@section('description', $product->tagline ?: 'Starter kit dari '.$site['site_name'])
@if ($product->image_url)
    @section('og_image', $product->image_url)
@endif

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <nav class="crumbs"><a href="{{ route('products.index') }}">Starter Kit</a><span>/</span>{{ $product->name }}</nav>
            @if ($product->badge)<span class="eyebrow">{{ $product->badge }}</span>@endif
            <h1>{{ $product->name }}</h1>
            @if ($product->tagline)<p class="lead">{{ $product->tagline }}</p>@endif
        </div>
    </section>

    <div class="wrap">
        <div class="detail">
            <div>
                <div class="showcase-art" style="transform:none;aspect-ratio:16/10;margin-bottom:40px">@include('partials.product-art')</div>

                @if ($product->features)
                    <div class="card" style="margin-bottom:32px;padding:clamp(24px,4vw,36px)">
                        <span class="kicker">Isi paket</span>
                        <h2 style="font-size:2rem;margin:8px 0 20px">Yang <em>kamu dapatkan.</em></h2>
                        <ul class="checks" style="font-size:1rem;gap:12px">@foreach ($product->features as $f)<li>{{ $f }}</li>@endforeach</ul>
                    </div>
                @endif

                @if ($product->description)
                    <div class="prose">{!! $product->description_html !!}</div>
                @endif
            </div>

            <aside class="sticky">
                <div class="card">
                    <span class="kicker">Harga</span>
                    <div style="margin:10px 0 6px">@include('partials.price')</div>
                    <p class="muted" style="font-size:.86rem">Sekali bayar. File dikirim ke email kamu.</p>
                    <a href="{{ route('products.buy', $product) }}" class="btn btn--gold btn--block" target="_blank" rel="noopener">
                        {{ $product->price > 0 ? 'Dapatkan sekarang' : 'Ambil gratis' }} @icon('arrow-up-right')
                    </a>
                    <ul class="checks" style="margin-top:20px;font-size:.86rem">
                        <li>Bayar dengan QRIS, e-wallet, atau transfer</li>
                        <li>Transaksi diproses aman oleh lynk.id</li>
                        <li>File langsung bisa diunduh</li>
                    </ul>
                </div>
                <div class="note note--ok">@icon('shield')<div><b>Bebas cemas</b>Kami tidak pernah meminta transfer ke rekening pribadi. Semua pembelian hanya melalui lynk.id.</div></div>
            </aside>
        </div>

        @if ($others->isNotEmpty())
            <section style="padding-bottom:clamp(72px,9vw,112px)">
                <div class="head"><div><span class="eyebrow">Lengkapi persiapanmu</span><h2>Produk <em>lainnya.</em></h2></div></div>
                <div class="grid grid-3">@each('partials.product-card', $others, 'product')</div>
            </section>
        @endif
    </div>
@endsection
