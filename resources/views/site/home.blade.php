@extends('layouts.site')

@php
    // Satu tautan opsional per step, untuk yang ingin tahu lebih.
    $links = [
        2 => [route('paths.index'), 'Lihat daftar profesi'],
        5 => [route('posts.index', ['kategori' => 'cv']), 'Baca panduan CV'],
        6 => [route('vacancies.index'), 'Lihat tempat cari kerja'],
    ];
@endphp

@section('content')
    <section class="hero">
        <div class="wrap">
            <p class="label">{{ $site['tagline'] }}</p>
            @php
                // Dua kata terakhir judul diberi warna.
                $words = preg_split('/\s+/', trim($site['hero_title']));
                $tail = count($words) > 2 ? array_splice($words, -2) : [];
            @endphp
            <h1>{{ implode(' ', $words) }}@if ($tail) <span class="hl">{{ implode(' ', $tail) }}</span>@endif</h1>
            <div class="hero-row">
                <div>
                    <p class="lead">{{ $site['hero_subtitle'] }}</p>
                    @if (filled($site['hero_quote'] ?? null))
                        <p class="hero-quote">{{ $site['hero_quote'] }}</p>
                    @endif
                    <div class="hero-cta">
                        <a href="#step-1" class="btn">Mulai dari Step 01 ↓</a>
                        <a href="{{ route('vacancies.index') }}" class="btn btn--ghost">Lihat tempat cari kerja</a>
                    </div>
                </div>
            </div>

            <nav class="metro" aria-label="Peta 7 step">
                @foreach ($steps as $step)
                    <a href="#step-{{ $step->number }}" class="station" style="{{ $step->style_vars }}">
                        <span class="station-dot mono">{{ $step->code }}</span>
                        <span class="station-name">{{ $step->title }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="roadmap">
        <div class="wrap">
            <ol class="road">
                @foreach ($steps as $step)
                    <li class="rstep" id="step-{{ $step->number }}" style="{{ $step->style_vars }}">
                        <div class="rstep-node" aria-hidden="true"><span class="mono">{{ $step->code }}</span></div>
                        <div class="rstep-body">
                            <p class="rstep-tag"><span class="mono">Step {{ $step->code }}</span>{{ $step->label }}</p>
                            <h2>{{ $step->title }}</h2>
                            <p class="rstep-goal">{{ $step->goal }}</p>

                            @if ($step->activities->isNotEmpty())
                                <ul class="points">
                                    @foreach ($step->activities->whereNull('learning_path_id') as $point)
                                        <li>{{ $point->text }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="rstep-foot">
                                <span class="output"><span class="mono">Hasil</span>{{ $step->output }}</span>
                                @isset($links[$step->number])
                                    <a href="{{ $links[$step->number][0] }}" class="more">{{ $links[$step->number][1] }} →</a>
                                @endisset
                            </div>

                            @if ($step->products->isNotEmpty())
                                <div class="lapak">
                                    @foreach ($step->products as $product)
                                        <div @class(['lapak-card', 'is-paid' => $product->price > 0])>
                                            <div class="lapak-top">
                                                @if ($product->badge)<span class="lapak-badge">{{ $product->badge }}</span>@else<span></span>@endif
                                                <span class="lapak-price">{{ $product->price_label }}@if ($product->compare_price_label) <s>{{ $product->compare_price_label }}</s>@endif</span>
                                            </div>
                                            <a href="{{ route('products.show', $product) }}" class="lapak-name">{{ $product->name }}</a>
                                            @if ($product->data_date)<span class="data-date">Data digenerate {{ $product->data_date->translatedFormat('j F Y') }}</span>@endif
                                            @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
                                            @if ($product->features)
                                                <ul>@foreach (array_slice($product->features, 0, 4) as $f)<li>{{ $f }}</li>@endforeach</ul>
                                            @endif
                                            <a href="{{ route('products.buy', $product) }}" class="btn btn--block" target="_blank" rel="noopener">{{ $product->price > 0 ? 'Beli '.$product->price_label : 'Ambil gratis' }} ↗</a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="head"><h2>Dari yang sudah sampai</h2></div>
                <div class="quotes">
                    @foreach ($testimonials as $t)
                        <figure class="quote">
                            <blockquote>{{ $t->quote }}</blockquote>
                            <figcaption>
                                @if ($t->photo_url)<img src="{{ $t->photo_url }}" alt="" class="avatar">@else<span class="avatar">{{ $t->initials }}</span>@endif
                                <span><b>{{ $t->name }}</b>{{ $t->outcome }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($site['founder_note'])
        <section class="section section--white">
            <div class="wrap letter">
                <p class="label">Kenapa situs ini dibuat</p>
                @foreach (preg_split('/\R{2,}/', trim($site['founder_note'])) as $para)<p>{{ $para }}</p>@endforeach
                @if ($site['founder_name'])<p class="letter-sign"><b>{{ $site['founder_name'] }}</b>{{ $site['founder_role'] }}</p>@endif
            </div>
        </section>
    @endif
@endsection
