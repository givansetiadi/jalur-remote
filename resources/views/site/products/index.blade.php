@extends('layouts.site')

@section('title', 'Starter Kit')
@section('description', 'Template CV ramah ATS, cover letter bahasa Inggris, database loker remote, dan bank jawaban interview. Pembayaran lewat lynk.id.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <h1>Starter kit</h1>
            <p class="lead">Bahan siap pakai untuk step-step di roadmap. Pembayaran dan pengiriman file diproses oleh lynk.id, file langsung masuk ke email setelah bayar.</p>
        </div>
    </section>

    <section class="wrap" style="padding-top:28px;padding-bottom:clamp(56px,8vw,88px)">
        @if ($products->isEmpty())
            <p class="empty">Produk sedang disiapkan.</p>
        @else
            <div class="products">@each('partials.product-card', $products, 'product')</div>
        @endif

        @if ($site['lynk_url'])
            <p style="margin-top:28px">Semua produk juga ada di <a href="{{ $site['lynk_url'] }}" target="_blank" rel="noopener">toko lynk.id kami ↗</a>. Kami tidak pernah meminta transfer ke rekening pribadi.</p>
        @endif
    </section>
@endsection
