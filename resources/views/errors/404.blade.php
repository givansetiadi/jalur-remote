@extends('layouts.site')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="page-head" style="border-bottom:0;padding:clamp(64px,10vw,120px) 0">
        <div class="wrap">
            <p class="label">404</p>
            <h1>Halaman ini tidak ada.</h1>
            <p class="lead">Mungkin sudah dipindahkan, atau lokernya sudah lama ditutup dan kami hapus.</p>
            <p style="margin-top:24px;display:flex;gap:10px;flex-wrap:wrap">
                <a href="{{ route('home') }}" class="btn">Ke roadmap</a>
                <a href="{{ route('vacancies.index') }}" class="btn btn--line">Lihat loker</a>
            </p>
        </div>
    </section>
@endsection
