@extends('layouts.site')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="wrap" style="padding:96px 16px;text-align:center;max-width:620px">
        <div style="font-size:3.5rem">🧭</div>
        <h1 style="font-size:2.2rem">Sepertinya kamu salah belok.</h1>
        <p class="muted">Halaman ini tidak ada atau sudah dipindahkan. Loker yang sudah lama ditutup juga bisa kami hapus.</p>
        <div class="hero-actions" style="justify-content:center">
            <a href="{{ route('vacancies.index') }}" class="btn btn--primary">Lihat loker terbaru</a>
            <a href="{{ route('home') }}" class="btn btn--ghost">Ke beranda</a>
        </div>
    </section>
@endsection
