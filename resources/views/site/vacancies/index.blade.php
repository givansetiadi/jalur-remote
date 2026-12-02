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
                        {{-- Harga sengaja tidak ditampilkan: pengunjung melihatnya di lynk.id. --}}
                        <a href="{{ route('products.buy', $pack) }}" @class(['pack', 'is-new' => $loop->first]) target="_blank" rel="noopener">
                            <div class="pack-top">
                                <span class="pack-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg></span>
                                @if ($pack->badge)<span class="pack-badge">{{ $pack->badge }}</span>@endif
                            </div>
                            <div>
                                <h3>{{ $pack->name }}</h3>
                                <span class="data-date">Update {{ $pack->data_date->translatedFormat('j F Y') }}</span>
                            </div>
                            @if ($pack->tagline)<p class="pack-sum">{{ $pack->tagline }}</p>@endif
                            <span class="pack-buy">Lihat di lynk.id ↗</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section class="wrap" style="padding-bottom:clamp(56px,8vw,88px)"><p class="empty">Data loker bulan ini sedang disiapkan. Cek lagi nanti ya.</p></section>
    @endif

@endsection
