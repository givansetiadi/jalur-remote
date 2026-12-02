@extends('layouts.admin')
@section('title', 'Ringkasan')

@section('content')
    <div class="main-head">
        <h1>Halo! 👋</h1>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ route('admin.vacancies.create') }}" class="btn">+ Loker</a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn--ghost">+ Artikel</a>
        </div>
    </div>

    <div class="stats">
        @foreach ($stats as [$label, $value, $url])
            <a href="{{ $url }}" class="stat"><span>{{ $label }}</span><b>{{ number_format($value, 0, ',', '.') }}</b></a>
        @endforeach
    </div>

    <div class="cols">
        <div class="card">
            <h2>🛍️ Produk paling banyak diklik</h2>
            <table class="mini">
                @forelse ($topProducts as $p)
                    <tr><td>{{ $p->name }}</td><td>{{ $p->clicks }} klik</td></tr>
                @empty
                    <tr><td class="sub">Belum ada data.</td></tr>
                @endforelse
            </table>
        </div>
        <div class="card">
            <h2>💼 Loker paling banyak dilamar</h2>
            <table class="mini">
                @forelse ($topVacancies as $v)
                    <tr><td>{{ $v->title }} <span class="sub">· {{ $v->company }}</span></td><td>{{ $v->clicks }} klik</td></tr>
                @empty
                    <tr><td class="sub">Belum ada data.</td></tr>
                @endforelse
            </table>
        </div>
        <div class="card">
            <h2>📝 Artikel paling dibaca</h2>
            <table class="mini">
                @forelse ($topPosts as $p)
                    <tr><td>{{ $p->title }}</td><td>{{ $p->views }}×</td></tr>
                @empty
                    <tr><td class="sub">Belum ada data.</td></tr>
                @endforelse
            </table>
        </div>
        <div class="card">
            <h2>⏳ Loker yang segera tutup</h2>
            <table class="mini">
                @forelse ($expiring as $v)
                    <tr><td><a href="{{ route('admin.vacancies.edit', $v) }}">{{ $v->title }}</a></td><td>{{ $v->deadline->translatedFormat('j M') }}</td></tr>
                @empty
                    <tr><td class="sub">Tidak ada.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
@endsection
