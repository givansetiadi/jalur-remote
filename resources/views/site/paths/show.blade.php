@extends('layouts.site')

@section('title', 'Jalur Belajar '.$path->title)
@section('description', $path->summary)

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <nav class="crumbs"><a href="{{ route('paths.index') }}">Jalur Belajar</a><span>/</span>{{ $path->title }}</nav>
            <div class="path-icon" style="width:68px;height:68px;margin-bottom:22px;background:rgba(220,194,139,.14);color:var(--gold-2)">{!! \App\Support\Icon::path($path->icon) !!}</div>
            <h1>{{ $path->title }}</h1>
            <p class="lead">{{ $path->summary }}</p>
            <div class="meta-line" style="margin-top:22px">
                <span>@icon('target') {{ $path->difficulty_label }}</span>
                @if ($path->duration_text)<span>@icon('clock') {{ $path->duration_text }}</span>@endif
                <span>@icon('map-pin') {{ count($path->step_list) }} pemberhentian</span>
            </div>
        </div>
    </section>

    <div class="wrap">
        <div class="detail">
            <div>
                <ol class="steps">
                    @foreach ($path->step_list as $step)
                        <li>
                            <h3>{{ $step['title'] }}</h3>
                            @if ($step['html'])<div class="card prose">{!! $step['html'] !!}</div>@endif
                        </li>
                    @endforeach
                </ol>

                @if ($vacancies->isNotEmpty())
                    <h2 style="margin:40px 0 24px;font-size:2rem">Sudah sampai tujuan? <em>Coba lamar ini.</em></h2>
                    <div class="grid grid-2">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
                @endif
            </div>

            <aside class="sticky">
                <div class="card">
                    <div class="facts">
                        <div><span>Level</span><b>{{ $path->difficulty_label }}</b></div>
                        <div><span>Durasi belajar</span><b>{{ $path->duration_text ?: '–' }}</b></div>
                        <div><span>Kisaran penghasilan</span><b>{{ $path->salary_text ?: '–' }}</b></div>
                        <div><span>Pemberhentian</span><b>{{ count($path->step_list) }} langkah</b></div>
                    </div>
                </div>

                @if ($path->product)
                    <div class="card product">
                        <div class="product-cover">@include('partials.product-art', ['product' => $path->product])</div>
                        <span class="kicker">Percepat perjalananmu</span>
                        <h3>{{ $path->product->name }}</h3>
                        @if ($path->product->tagline)<p>{{ $path->product->tagline }}</p>@endif
                        @include('partials.price', ['product' => $path->product])
                        <a href="{{ route('products.buy', $path->product) }}" class="btn btn--gold btn--block" target="_blank" rel="noopener">Dapatkan sekarang @icon('arrow-up-right')</a>
                    </div>
                @endif

                @if ($others->isNotEmpty())
                    <div class="card">
                        <span class="kicker">Jalur lain</span>
                        @foreach ($others as $other)
                            <a href="{{ route('paths.show', $other) }}" style="display:flex;gap:12px;align-items:center;padding:12px 0;text-decoration:none;color:var(--ink);font-weight:600;border-bottom:1px solid var(--line)">
                                <span class="path-icon" style="width:36px;height:36px;border-radius:10px;font-size:1rem">{!! \App\Support\Icon::path($other->icon) !!}</span> {{ $other->title }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
