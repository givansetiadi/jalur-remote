@extends('layouts.site')

@section('title', 'Starter Kit Kerja Remote')
@section('description', 'Template CV ramah ATS, cover letter bahasa Inggris, database loker remote, dan bank jawaban interview. Pembayaran aman lewat lynk.id.')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="eyebrow">Starter kit</span>
            <h1>Bahan lamaran yang membuatmu <em>tampil lebih siap.</em></h1>
            <p class="lead">Tidak perlu menyusun dari nol. Pembayaran dan pengiriman file diproses aman oleh lynk.id, dan file langsung masuk ke email setelah bayar.</p>
            <div class="meta-line" style="margin-top:24px">
                <span>@icon('download') Akses instan</span>
                <span>@icon('card') QRIS, e-wallet, transfer</span>
                <span>@icon('clock') Sekali bayar, pakai selamanya</span>
            </div>
        </div>
    </section>

    <section class="wrap" style="padding-top:clamp(48px,7vw,80px);padding-bottom:clamp(72px,9vw,112px)">
        @if ($products->isEmpty())
            <div class="empty">@icon('sparkle')Produk sedang disiapkan.</div>
        @else
            <div class="grid grid-3">@each('partials.product-card', $products, 'product')</div>
        @endif

        @if ($site['lynk_url'])
            <div class="seal" style="margin-top:48px;justify-content:space-between;flex-wrap:wrap">
                <div style="display:flex;gap:18px;align-items:center">
                    <div class="seal-badge">@icon('lock')</div>
                    <div><b>Belanja aman di toko resmi kami</b><span>Semua transaksi diproses oleh lynk.id. Kami tidak pernah meminta transfer ke rekening pribadi.</span></div>
                </div>
                <a href="{{ $site['lynk_url'] }}" class="btn btn--dark" target="_blank" rel="noopener">Buka toko lynk.id @icon('arrow-up-right')</a>
            </div>
        @endif
    </section>
@endsection
