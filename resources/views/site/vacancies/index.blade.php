@extends('layouts.site')

@section('title', 'Loker Remote')
@section('description', 'Loker remote dan WFH yang dicek ke sumber resmi: customer support, virtual assistant, penulis, desainer, marketing, developer.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 06</p>
            <h1>Loker remote</h1>
            <p class="lead">Rangkuman loker dari beberapa sumber, yang sudah kita rangkum dan update. Silakan dicek, barangkali ada jodohnya temen-temen semuanya.</p>
        </div>
    </section>

    @if ($dataPacks->isNotEmpty())
        <section class="packs">
            <div class="wrap">
                <div class="packs-head">
                    <div>
                        <h2>Data loker per bidang</h2>
                        <p>Rangkuman loker remote dalam satu file Excel, diperbarui tiap beberapa hari sekali.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="packs-all">Semua di lapak →</a>
                </div>
                <div class="packs-row">
                    @foreach ($dataPacks as $pack)
                        <article @class(['pack', 'is-new' => $loop->first])>
                            <div class="pack-top">
                                <span class="pack-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg></span>
                                @if ($pack->badge)<span class="pack-badge">{{ $pack->badge }}</span>@endif
                            </div>
                            <h3><a href="{{ route('products.show', $pack) }}">{{ $pack->name }}</a></h3>
                            <span class="data-date">Data {{ $pack->data_date->translatedFormat('j F Y') }}</span>
                            <div class="pack-foot">
                                <span class="pack-price">{{ $pack->price_label }}@if ($pack->compare_price_label) <s>{{ $pack->compare_price_label }}</s>@endif</span>
                                <a href="{{ route('products.buy', $pack) }}" class="pack-buy" target="_blank" rel="noopener">{{ $pack->price > 0 ? 'Beli' : 'Ambil' }} ↗</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section class="wrap" style="padding-bottom:clamp(56px,8vw,88px)"><p class="empty">Data loker bulan ini sedang disiapkan. Cek lagi nanti ya.</p></section>
    @endif

@endsection
