@extends('layouts.site')

@section('title', 'Jalur Belajar '.$path->title)
@section('description', $path->summary)

@section('content')
    <div class="wrap">
        <nav class="breadcrumb"><a href="{{ route('paths.index') }}">Jalur Belajar</a> / {{ $path->title }}</nav>
        <section class="page-head" style="padding-top:16px">
            <div class="path-icon" style="width:72px;height:72px;font-size:2.4rem;margin-bottom:16px" aria-hidden="true">{{ $path->icon }}</div>
            <h1>{{ $path->title }}</h1>
            <p>{{ $path->summary }}</p>
        </section>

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
                    <h2 style="margin-top:40px;font-size:1.4rem">Sudah sampai langkah terakhir? Coba lamar ini.</h2>
                    <div class="grid grid-2">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
                @endif
            </div>

            <aside class="sticky">
                <div class="card">
                    <div class="facts">
                        <div><span>Level</span><b>{{ $path->difficulty_label }}</b></div>
                        <div><span>Waktu belajar</span><b>{{ $path->duration_text ?: '-' }}</b></div>
                        <div><span>Kisaran penghasilan</span><b>{{ $path->salary_text ?: '-' }}</b></div>
                        <div><span>Jumlah langkah</span><b>{{ count($path->step_list) }}</b></div>
                    </div>
                </div>

                @if ($path->product)
                    <div class="card product">
                        <span class="eyebrow">Percepat dengan</span>
                        <h3>{{ $path->product->name }}</h3>
                        @if ($path->product->tagline)<p>{{ $path->product->tagline }}</p>@endif
                        <div class="price"><b>{{ $path->product->price_label }}</b>@if ($path->product->compare_price_label)<s>{{ $path->product->compare_price_label }}</s>@endif</div>
                        <a href="{{ route('products.buy', $path->product) }}" class="btn btn--primary btn--block" target="_blank" rel="noopener">Ambil di lynk.id ↗</a>
                    </div>
                @endif

                @if ($others->isNotEmpty())
                    <div class="card">
                        <span class="eyebrow">Jalur lain</span>
                        @foreach ($others as $other)
                            <a href="{{ route('paths.show', $other) }}" style="display:flex;gap:10px;align-items:center;padding:8px 0;text-decoration:none;color:var(--ink);font-weight:600">
                                <span aria-hidden="true">{{ $other->icon }}</span> {{ $other->title }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
