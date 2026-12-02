@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Loker Remote')
@section('description', 'Daftar loker remote dan WFH yang sudah dicek ke sumber resmi: customer support, virtual assistant, penulis, desainer, marketing, developer.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <span class="eyebrow">Loker remote</span>
            <h1>Cari kerja yang bisa dari mana saja.</h1>
            <p>Loker bertanda <span class="verified">✓ Sudah dicek</span> sudah kami cocokkan dengan situs resmi perusahaan. Ingat: perusahaan asli <strong>tidak pernah</strong> meminta biaya dari pelamar.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:72px">
        <form class="filters" method="get" action="{{ route('vacancies.index') }}">
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari posisi atau perusahaan…" aria-label="Kata kunci">
            <select name="kategori" aria-label="Bidang">
                <option value="">Semua bidang</option>
                @foreach (Options::JOB_CATEGORIES as $key => $label)<option value="{{ $key }}" @selected(($filters['kategori'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="level" aria-label="Level">
                <option value="">Semua level</option>
                @foreach (Options::LEVELS as $key => $label)<option value="{{ $key }}" @selected(($filters['level'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="asal" aria-label="Asal perusahaan">
                <option value="">Lokal & luar</option>
                @foreach (Options::SCOPES as $key => $label)<option value="{{ $key }}" @selected(($filters['asal'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <select name="tipe" aria-label="Tipe kerja">
                <option value="">Semua tipe</option>
                @foreach (Options::JOB_TYPES as $key => $label)<option value="{{ $key }}" @selected(($filters['tipe'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn btn--primary">Cari</button>
            <label class="check"><input type="checkbox" name="tanpa_inggris" value="1" @checked($filters['tanpa_inggris'] ?? false)> Hanya yang tidak wajib bahasa Inggris</label>
        </form>

        <div class="result-count">{{ $vacancies->total() }} loker ditemukan</div>

        @if ($vacancies->isEmpty())
            <div class="empty">
                <div class="empty-icon">🔎</div>
                <p>Belum ada loker yang cocok dengan filter ini.</p>
                <a href="{{ route('vacancies.index') }}" class="btn btn--ghost btn--sm">Hapus filter</a>
            </div>
        @else
            <div class="grid grid-3">
                @each('partials.vacancy-card', $vacancies, 'vacancy')
            </div>
            {{ $vacancies->links() }}
        @endif

        <div style="margin-top:56px">@include('partials.join')</div>
    </section>
@endsection
