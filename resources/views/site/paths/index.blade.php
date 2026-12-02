@extends('layouts.site')

@section('title', 'Jalur Belajar Kerja Remote')
@section('description', 'Pilih profesi remote dan ikuti langkah belajarnya dari nol: customer support, virtual assistant, penulis, social media, developer.')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="eyebrow">Jalur belajar</span>
            <h1>Satu profesi. Satu rute. <em>Sampai siap melamar.</em></h1>
            <p class="lead">Jangan mempelajari semuanya sekaligus. Pilih satu profesi, ikuti langkahnya sampai selesai, lalu mulai melamar. Semua sumber belajarnya gratis.</p>
        </div>
    </section>

    <section class="wrap" style="padding-top:clamp(48px,7vw,80px);padding-bottom:clamp(72px,9vw,112px)">
        @if ($paths->isEmpty())
            <div class="empty">@icon('compass')Jalur belajar sedang disusun.</div>
        @else
            <div class="grid grid-3">@each('partials.path-card', $paths, 'path')</div>
        @endif

        <div class="seal" style="margin-top:48px;justify-content:space-between;flex-wrap:wrap">
            <div style="display:flex;gap:18px;align-items:center">
                <div class="seal-badge">@icon('target')</div>
                <div><b>Belum yakin memilih yang mana?</b><span>Untuk pemula, jalur tercepat menuju kerja remote biasanya Customer Support atau Virtual Assistant.</span></div>
            </div>
            <a href="{{ route('vacancies.index', ['level' => 'pemula']) }}" class="btn btn--dark">Loker ramah pemula @icon('arrow-right')</a>
        </div>
    </section>
@endsection
