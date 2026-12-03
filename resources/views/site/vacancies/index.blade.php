@extends('layouts.site')

@section('title', 'Tempat Cari Kerja')
@section('description', 'Daftar tempat cari kerja remote dan luar negeri yang tepercaya: LinkedIn, JobStreet, Glints, Upwork, Fiverr, We Work Remotely, dan lainnya.')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('home') }}">Roadmap</a> / Step 06</p>
            <h1>Tempat cari kerja</h1>
            <p class="lead">Situs-situs tepercaya untuk cari loker remote, proyek freelance, dan kerja ke luar negeri. Pilih yang sesuai tujuanmu, lalu lamar langsung di situs aslinya.</p>
            <nav class="src-jump" aria-label="Lompat ke kelompok">
                @foreach ($groups as $key => $group)
                    <a href="#{{ $key }}">{{ $group['title'] }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    <div class="wrap src-page">
        @foreach ($groups as $key => $group)
            <section class="src-group" id="{{ $key }}" style="--c:{{ $group['color'][0] }};--t:{{ $group['color'][1] }}">
                <div class="src-head">
                    <h2>{{ $group['title'] }}</h2>
                    <p>{{ $group['intro'] }}</p>
                </div>
                <div class="src-grid">
                    @foreach ($group['items'] as $item)
                        <a href="{{ $item['url'] }}" class="src-card" target="_blank" rel="noopener nofollow">
                            <div class="src-top">
                                <span class="src-mark" aria-hidden="true">{{ mb_substr($item['name'], 0, 1) }}</span>
                                <div>
                                    <h3>{{ $item['name'] }}</h3>
                                    <span class="src-host">{{ preg_replace('#^https?://(www\.)?#', '', rtrim($item['url'], '/')) }}</span>
                                </div>
                            </div>
                            <p>{{ $item['desc'] }}</p>
                            <div class="src-tags">
                                @foreach ($item['tags'] as $tag)<span>{{ $tag }}</span>@endforeach
                            </div>
                            <span class="src-go">Buka situs ↗</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach

        <section class="src-tips">
            <div>
                <h2>Sebelum melamar</h2>
                <ul>
                    <li>Perusahaan asli <b>tidak pernah</b> meminta biaya pendaftaran, pelatihan, atau deposit.</li>
                    <li>Lamar lewat situs aslinya. Hati-hati kalau diajak pindah ke WhatsApp atau Telegram sebelum ada kontrak.</li>
                    <li>Untuk kerja ke luar negeri, pastikan agennya terdaftar resmi dan berangkat dengan visa kerja, bukan visa turis.</li>
                </ul>
            </div>
            <div class="src-tips-cta">
                <a href="{{ route('scam-check') }}" class="btn">Cek loker palsu</a>
                <a href="{{ route('posts.show', 'tempat-cari-kerja-remote-upwork-dan-lainnya') }}" class="btn btn--ghost">Panduan lengkap Upwork, Fiverr, dll.</a>
                <a href="{{ route('review-cv') }}" class="btn btn--ghost">Siapkan CV dulu</a>
            </div>
        </section>
    </div>
@endsection
