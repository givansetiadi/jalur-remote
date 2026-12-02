@extends('layouts.site')

@section('title', 'Profesi Remote')
@section('description', 'Bandingkan profesi remote: customer support, virtual assistant, penulis, desainer, marketer, data analyst, developer.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 02</p>
            <h1>Profesi remote</h1>
            <p class="lead">Bandingkan level, lama belajar, dan kisaran penghasilan. Buka salah satu untuk melihat langkah belajarnya.</p>
        </div>
    </section>

    <section class="wrap" style="padding-top:28px;padding-bottom:clamp(56px,8vw,88px)">
        @if ($paths->isEmpty())
            <p class="empty">Daftar profesi sedang disusun.</p>
        @else
            @include('partials.path-table')
        @endif
        <p class="muted" style="margin-top:18px;font-size:.9rem">Angka penghasilan adalah perkiraan kasar dan sangat bergantung pada pengalaman, perusahaan, dan negara klien.</p>
    </section>
@endsection
