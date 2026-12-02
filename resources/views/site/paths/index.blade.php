@extends('layouts.site')

@section('title', 'Jalur Belajar Kerja Remote')
@section('description', 'Pilih profesi remote dan ikuti langkah belajarnya dari nol: customer support, virtual assistant, penulis, desainer, social media, developer.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <span class="eyebrow">Jalur belajar</span>
            <h1>Mulai dari nol? Pilih satu rute dulu.</h1>
            <p>Jangan belajar semuanya sekaligus. Pilih satu profesi, ikuti langkahnya sampai selesai, lalu mulai melamar. Semua sumber belajarnya gratis.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:72px">
        @if ($paths->isEmpty())
            <div class="empty"><div class="empty-icon">🧭</div>Jalur belajar sedang disusun.</div>
        @else
            <div class="grid grid-3">@each('partials.path-card', $paths, 'path')</div>
        @endif

        <div class="card" style="margin-top:40px;display:flex;gap:20px;align-items:center;justify-content:space-between;flex-wrap:wrap">
            <div>
                <h3 style="margin-bottom:4px">Masih bingung pilih yang mana?</h3>
                <p class="muted" style="margin:0">Paling cepat dapat kerja untuk pemula biasanya: <b>Customer Support</b> atau <b>Virtual Assistant</b>.</p>
            </div>
            <a href="{{ route('vacancies.index', ['level' => 'pemula']) }}" class="btn btn--primary">Lihat loker ramah pemula</a>
        </div>
    </section>
@endsection
