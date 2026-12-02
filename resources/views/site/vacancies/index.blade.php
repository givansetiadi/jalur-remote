@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Loker Remote')
@section('description', 'Loker remote dan WFH yang dicek ke sumber resmi: customer support, virtual assistant, penulis, desainer, marketing, developer.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 06</p>
            <h1>Loker remote</h1>
            <p class="lead">Loker bercap <span class="stamp" style="vertical-align:middle;margin:0 2px"><b>Dicek</b></span> sudah kami cocokkan dengan situs resmi perusahaan. Perusahaan yang asli tidak pernah meminta biaya dari pelamar.</p>
        </div>
    </section>

    @if ($dataPacks->isNotEmpty())
        <section class="packs">
            <div class="wrap">
                <div class="packs-head">
                    <div>
                        <h2>Data loker per bidang</h2>
                        <p>Rangkuman loker remote dalam satu file Excel, diperbarui tiap bulan.</p>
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
    @endif

    <section class="wrap" style="padding-bottom:clamp(56px,8vw,88px)">
        <form class="filters" method="get" action="{{ route('vacancies.index') }}">
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Posisi atau perusahaan" aria-label="Kata kunci">
            <select name="kategori" aria-label="Bidang">
                <option value="">Semua bidang</option>
                @foreach (Options::JOB_CATEGORIES as $key => $label)<option value="{{ $key }}" @selected(($filters['kategori'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="level" aria-label="Level">
                <option value="">Semua level</option>
                @foreach (Options::LEVELS as $key => $label)<option value="{{ $key }}" @selected(($filters['level'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="asal" aria-label="Asal perusahaan">
                <option value="">Lokal & luar</option>
                @foreach (Options::SCOPES as $key => $label)<option value="{{ $key }}" @selected(($filters['asal'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="tipe" aria-label="Tipe kerja">
                <option value="">Semua tipe</option>
                @foreach (Options::JOB_TYPES as $key => $label)<option value="{{ $key }}" @selected(($filters['tipe'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn">Cari</button>
            <label class="check"><input type="checkbox" name="tanpa_inggris" value="1" @checked($filters['tanpa_inggris'] ?? false)> Tidak wajib bahasa Inggris</label>
        </form>

        <p class="count">{{ $vacancies->total() }} loker · yang sudah dicek tampil lebih dulu</p>

        @if ($vacancies->isEmpty())
            <p class="empty">Belum ada loker yang cocok. <a href="{{ route('vacancies.index') }}">Hapus filter</a></p>
        @else
            <div class="jobs">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
            {{ $vacancies->links() }}
        @endif

    </section>
@endsection
