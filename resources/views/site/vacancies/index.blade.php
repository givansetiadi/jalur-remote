@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Loker Remote Terverifikasi')
@section('description', 'Loker remote dan WFH yang diverifikasi ke sumber resmi: customer support, virtual assistant, penulis, desainer, marketing, developer.')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="eyebrow">Loker remote</span>
            <h1>Peluang kerja dari mana saja, <em>sudah kami saring.</em></h1>
            <p class="lead">Loker berlabel Terverifikasi telah dicocokkan dengan sumber resmi perusahaan. Ingat: perusahaan yang asli tidak pernah meminta biaya dari pelamar.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:clamp(72px,9vw,112px)">
        <form class="filters" method="get" action="{{ route('vacancies.index') }}">
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari posisi atau perusahaan" aria-label="Kata kunci">
            <select name="kategori" aria-label="Bidang">
                <option value="">Semua bidang</option>
                @foreach (Options::JOB_CATEGORIES as $key => $label)<option value="{{ $key }}" @selected(($filters['kategori'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="level" aria-label="Level">
                <option value="">Semua level</option>
                @foreach (Options::LEVELS as $key => $label)<option value="{{ $key }}" @selected(($filters['level'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="asal" aria-label="Asal perusahaan">
                <option value="">Lokal & luar negeri</option>
                @foreach (Options::SCOPES as $key => $label)<option value="{{ $key }}" @selected(($filters['asal'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="tipe" aria-label="Tipe kerja">
                <option value="">Semua tipe</option>
                @foreach (Options::JOB_TYPES as $key => $label)<option value="{{ $key }}" @selected(($filters['tipe'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn btn--dark">@icon('search') Cari</button>
            <label class="check"><input type="checkbox" name="tanpa_inggris" value="1" @checked($filters['tanpa_inggris'] ?? false)> Hanya yang tidak mewajibkan bahasa Inggris</label>
        </form>

        <div class="result-count">{{ $vacancies->total() }} loker ditemukan · yang terverifikasi ditampilkan lebih dulu</div>

        @if ($vacancies->isEmpty())
            <div class="empty">
                @icon('search')
                <p>Belum ada loker yang cocok dengan filter ini.</p>
                <a href="{{ route('vacancies.index') }}" class="btn btn--line btn--sm">Hapus filter</a>
            </div>
        @else
            <div class="grid grid-3">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
            {{ $vacancies->links() }}
        @endif

        <div style="margin-top:clamp(64px,8vw,96px)">@include('partials.join')</div>
    </section>
@endsection
