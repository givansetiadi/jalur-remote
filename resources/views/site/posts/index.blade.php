@extends('layouts.site')
@use('App\Support\Options')

@section('title', 'Belajar Kerja Remote')
@section('description', 'Panduan, tips CV, interview, freelance, dan cerita seputar kerja remote dalam bahasa Indonesia.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <span class="eyebrow">Belajar</span>
            <h1>Panduan & cerita kerja remote.</h1>
            <p>Tulisan praktis yang bisa langsung kamu terapkan, dari menyusun CV sampai menghadapi interview dengan perusahaan luar negeri.</p>
        </div>
    </section>

    <section class="wrap" style="padding-bottom:72px">
        <nav class="tabs" aria-label="Kategori">
            <a href="{{ route('posts.index') }}" @class(['is-active' => empty($filters['kategori'])])>Semua</a>
            @foreach (Options::POST_CATEGORIES as $key => $label)
                <a href="{{ route('posts.index', ['kategori' => $key]) }}" @class(['is-active' => ($filters['kategori'] ?? '') === $key])>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($posts->isEmpty())
            <div class="empty"><div class="empty-icon">📝</div>Belum ada artikel di kategori ini.</div>
        @else
            <div class="grid grid-3">@each('partials.post-card', $posts, 'post')</div>
            {{ $posts->links() }}
        @endif
    </section>
@endsection
