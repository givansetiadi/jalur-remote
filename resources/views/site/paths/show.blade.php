@extends('layouts.site')

@section('title', $path->title)
@section('description', $path->summary)

@section('content')
    @php
        $steps = $path->step_list;
    @endphp

    <div class="pd" style="{{ $colorVars }}">
        <section class="pd-hero">
            <div class="wrap">
                <p class="crumbs"><a href="{{ route('paths.index') }}">Profesi</a> / {{ $path->title }}</p>
                <div class="pd-title">
                    <span class="pd-icon">@include('partials.path-icon', ['icon' => $path->icon])</span>
                    <div>
                        <span @class(['prof-level', 'is-easy' => $path->difficulty === 'pemula'])>{{ $path->difficulty === 'pemula' ? 'Ramah pemula' : $path->difficulty_label }}</span>
                        <h1>{{ $path->title }}</h1>
                    </div>
                </div>
                <p class="lead">{{ $path->summary }}</p>

                <dl class="pd-stats">
                    <div><dt>Lama belajar</dt><dd>{{ $path->duration_text ?: '–' }}</dd></div>
                    <div><dt>Perkiraan penghasilan</dt><dd>@foreach ($path->salary_lines as $s)<span>{{ $s }}</span>@endforeach</dd></div>
                    <div><dt>Langkah belajar</dt><dd>{{ count($steps) }} langkah</dd></div>
                </dl>

                @if ($steps)
                    <div class="pd-cta">
                        <a href="#langkah-1" class="btn">Mulai langkah 1 ↓</a>
                        @if ($path->product)<a href="{{ route('products.show', $path->product) }}" class="btn btn--line">Lihat {{ $path->product->name }}</a>@endif
                    </div>
                @endif
            </div>
        </section>

        <div class="wrap pd-body">
            <div>
                <h2 class="pd-h">Langkah belajar</h2>
                <ol class="pd-steps">
                    @foreach ($steps as $step)
                        <li id="langkah-{{ $loop->iteration }}">
                            <span class="pd-num">{{ $loop->iteration }}</span>
                            <div class="pd-card">
                                <h3>{{ $step['title'] }}</h3>
                                @if ($step['html'])<div class="prose">{!! $step['html'] !!}</div>@endif
                            </div>
                        </li>
                    @endforeach
                    <li class="pd-done">
                        <span class="pd-num" aria-hidden="true">✓</span>
                        <div class="pd-card">
                            <h3>Siap melamar</h3>
                            <p>Lanjutkan ke roadmap untuk menyiapkan portofolio, CV, dan mulai melamar.</p>
                            <a href="{{ route('home') }}#step-4" class="pd-link">Lanjut ke Step 04: Buat portofolio →</a>
                        </div>
                    </li>
                </ol>

                @if ($vacancies->isNotEmpty())
                    <h2 class="pd-h" style="margin-top:48px">Loker ramah pemula</h2>
                    <div class="jobs">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
                    <p style="margin-top:12px"><a href="{{ route('vacancies.index') }}" class="pd-link">Lihat semua loker remote →</a></p>
                @endif
            </div>

            <aside class="side">
                @if ($path->product)
                    <div>
                        <p class="pd-side-label">Bantu kamu lebih cepat</p>
                        @include('partials.product-card', ['product' => $path->product])
                    </div>
                @endif

                @if ($others->isNotEmpty())
                    <div>
                        <p class="pd-side-label">Profesi lain</p>
                        <div class="pd-others">
                            @foreach ($others as $other)
                                <a href="{{ route('paths.show', $other) }}" style="{{ $other->color_vars }}">
                                    <span class="prof-icon">@include('partials.path-icon', ['icon' => $other->icon])</span>
                                    <span><b>{{ $other->title }}</b><small>{{ $other->duration_text }}</small></span>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('paths.index') }}" class="pd-link" style="display:inline-block;margin-top:10px">Semua profesi →</a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
