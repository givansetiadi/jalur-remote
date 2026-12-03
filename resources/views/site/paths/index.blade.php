@extends('layouts.site')

@section('title', 'Profesi Remote')
@section('description', 'Bandingkan profesi remote: customer support, virtual assistant, penulis, desainer, marketer, data analyst, developer.')

@php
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
                    <a href="{{ route('paths.show', $path) }}" class="prof" style="{{ \App\Models\LearningPath::colorVars($loop->index) }}">
                        <div class="prof-top">
                            <span class="prof-icon">@include('partials.path-icon', ['icon' => $path->icon])</span>
                            <span @class(['prof-level', 'is-easy' => $path->difficulty === 'pemula'])>{{ $path->difficulty === 'pemula' ? 'Ramah pemula' : $path->difficulty_label }}</span>
                        </div>
                        <h2>{{ $path->title }}</h2>
                        <p class="prof-sum">{{ $path->summary }}</p>
                        <dl class="prof-meta">
                            <div><dt>Lama belajar</dt><dd>{{ $path->duration_text ?: '–' }}</dd></div>
                            <div><dt>Gaji pasar (umum)</dt><dd>@foreach ($path->salary_lines as $s)<span>{{ $s }}</span>@endforeach</dd></div>
                        </dl>
                        <span class="prof-go">Lihat langkah belajar <span aria-hidden="true">→</span></span>
                    </a>
                @endforeach
            </div>
        @endif
        <p class="muted prof-note">Angka penghasilan diambil dari JobStreet, Indeed Indonesia, dan Upwork, sesuai sumber yang tertulis. Ini gaji pasar secara umum, bukan khusus kerja remote. Gaji nyata bergantung pada pengalaman, kota, perusahaan, dan negara klien.</p>
    </section>
@endsection
