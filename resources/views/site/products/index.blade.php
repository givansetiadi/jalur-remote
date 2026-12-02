@extends('layouts.site')

@section('title', 'Lapak Starter Kit')
@section('description', 'Template CV ATS, cover letter bahasa Inggris, database loker remote, dan bank jawaban interview. Bayar aman lewat lynk.id.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <span class="eyebrow">Lapak</span>
            <h1>Bahan siap pakai untuk melamar kerja remote.</h1>
            <p>Hemat waktu menyusun dari nol. Pembayaran dan pengiriman file diproses aman oleh lynk.id. File langsung masuk ke email setelah bayar.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:72px">
        @if ($products->isEmpty())
            <div class="empty"><div class="empty-icon">🎒</div>Produk sedang disiapkan.</div>
        @else
            <div class="grid grid-3">@each('partials.product-card', $products, 'product')</div>
        @endif

        @if ($site['lynk_url'])
            <div class="card" style="margin-top:40px;display:flex;gap:20px;align-items:center;justify-content:space-between;flex-wrap:wrap">
                <div>
                    <h3 style="margin-bottom:4px">Lihat semua produk di toko lynk.id</h3>
                    <p class="muted" style="margin:0">Bayar pakai QRIS, e-wallet, atau transfer bank.</p>
                </div>
                <a href="{{ $site['lynk_url'] }}" class="btn btn--primary" target="_blank" rel="noopener">Buka toko ↗</a>
            </div>
        @endif
    </section>
@endsection
