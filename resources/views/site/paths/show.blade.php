@extends('layouts.site')

@section('title', $path->title)
@section('description', $path->summary)

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('paths.index') }}">Profesi</a> / {{ $path->title }}</p>
            <h1>{{ $path->title }}</h1>
            <p class="lead">{{ $path->summary }}</p>
        </div>
    </section>

    <div class="wrap">
        <div class="detail">
            <div>
                <ol class="steps">
                    @foreach ($path->step_list as $step)
                        <li>
                            <div>
                                <h3>{{ $step['title'] }}</h3>
                                @if ($step['html'])<div class="prose">{!! $step['html'] !!}</div>@endif
                            </div>
                        </li>
                    @endforeach
                </ol>

                @if ($vacancies->isNotEmpty())
                    <h2 style="margin:44px 0 12px">Loker ramah pemula</h2>
                    <div class="jobs">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
                @endif
            </div>

            <aside class="side">
                <div class="facts">
                    <div><span>Level</span><b>{{ $path->difficulty_label }}</b></div>
                    <div><span>Lama belajar</span><b>{{ $path->duration_text ?: '–' }}</b></div>
                    <div><span>Penghasilan</span><b>{{ \Illuminate\Support\Str::after($path->salary_text ?? '–', 'Perkiraan ') }}</b></div>
                </div>
                <a href="{{ route('home') }}#step-3" class="btn btn--block">Buka roadmap untuk profesi ini</a>
                @if ($path->product)
                    @include('partials.product-card', ['product' => $path->product])
                @endif
                @if ($others->isNotEmpty())
                    <div>
                        <p class="label" style="margin-bottom:6px">Profesi lain</p>
                        @foreach ($others as $other)<a href="{{ route('paths.show', $other) }}" style="display:block;padding:6px 0">{{ $other->title }}</a>@endforeach
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
