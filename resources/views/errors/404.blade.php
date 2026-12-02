@extends('layouts.site')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="page-hero" style="text-align:center;padding:clamp(88px,14vw,160px) 0">
        <div class="wrap" style="max-width:680px">
            <span class="eyebrow">404 · Rute tidak ditemukan</span>
            <h1>Sepertinya kamu <em>salah belok.</em></h1>
            <p class="lead" style="margin-inline:auto">Halaman ini tidak ada atau sudah dipindahkan. Loker yang sudah lama ditutup juga bisa kami hapus.</p>
            <div class="hero-actions" style="justify-content:center">
                <a href="{{ route('vacancies.index') }}" class="btn btn--gold">Lihat loker terbaru @icon('arrow-right')</a>
                <a href="{{ route('home') }}" class="btn btn--line">Ke beranda</a>
            </div>
        </div>
    </section>
@endsection
