@extends('layouts.site')

@section('title', 'Profesi Remote')
@section('description', 'Bandingkan profesi remote: customer support, virtual assistant, penulis, desainer, marketer, data analyst, developer.')

@php
    // Warna kartu bergiliran, memakai warna jalur roadmap: [warna, warna muda].
    $palette = [
        ['#e0562c', '#fdeae3'], ['#c98a00', '#fdf3dc'], ['#2e9e5b', '#e3f4ea'], ['#138a8a', '#ddf1f1'],
        ['#3a4bc0', '#e6e9fa'], ['#7a4bb5', '#efe8f8'], ['#d23b6e', '#fbe5ed'],
    ];
    $beginner = $paths->where('difficulty', 'pemula')->count();
@endphp

@section('content')
    <section class="prof-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 02</p>
            <h1>Pilih satu profesi remote</h1>
            <p class="lead">Bandingkan level, lama belajar, dan kisaran penghasilan. Klik salah satu untuk melihat langkah belajarnya.</p>
            @if ($paths->isNotEmpty())
                <p class="prof-count"><b>{{ $paths->count() }}</b> profesi<span aria-hidden="true">·</span><b>{{ $beginner }}</b> ramah pemula</p>
            @endif
        </div>
    </section>

    <section class="wrap prof-wrap">
        @if ($paths->isEmpty())
            <p class="empty">Daftar profesi sedang disusun.</p>
        @else
            <div class="prof-grid">
                @foreach ($paths as $path)
                    @php
                        [$c, $t] = $palette[$loop->index % count($palette)];
                        $salary = array_filter(array_map('trim', explode('·', \Illuminate\Support\Str::after($path->salary_text ?? '', 'Perkiraan ')))) ?: ['–'];
                    @endphp
                    <a href="{{ route('paths.show', $path) }}" class="prof" style="--c:{{ $c }};--t:{{ $t }}">
                        <div class="prof-top">
                            <span class="prof-icon">@include('partials.path-icon', ['icon' => $path->icon])</span>
                            <span @class(['prof-level', 'is-easy' => $path->difficulty === 'pemula'])>{{ $path->difficulty === 'pemula' ? 'Ramah pemula' : $path->difficulty_label }}</span>
                        </div>
                        <h2>{{ $path->title }}</h2>
                        <p class="prof-sum">{{ $path->summary }}</p>
                        <dl class="prof-meta">
                            <div><dt>Lama belajar</dt><dd>{{ $path->duration_text ?: '–' }}</dd></div>
                            <div><dt>Perkiraan penghasilan</dt><dd>@foreach ($salary as $s)<span>{{ $s }}</span>@endforeach</dd></div>
                        </dl>
                        <span class="prof-go">Lihat langkah belajar <span aria-hidden="true">→</span></span>
                    </a>
                @endforeach
            </div>
        @endif
        <p class="muted prof-note">Angka penghasilan adalah perkiraan kasar dan sangat bergantung pada pengalaman, perusahaan, dan negara klien.</p>
    </section>
@endsection
