@extends('layouts.admin')
@section('title', 'Artikel')

@section('content')
    <div class="main-head">
        <h1>Artikel</h1>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <form class="search" method="get"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul"></form>
            <a href="{{ route('admin.posts.create') }}" class="btn">+ Artikel baru</a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Dibaca</th><th></th></tr></thead>
            <tbody>
                @forelse ($posts as $p)
                    <tr>
                        <td><a href="{{ route('admin.posts.edit', $p) }}"><b>{{ $p->title }}</b></a><div class="sub">{{ $p->published_at?->translatedFormat('j M Y H:i') }}</div></td>
                        <td>{{ $p->category_label }}</td>
                        <td>
                            @if (! $p->is_published)<span class="tag">Draf</span>
                            @elseif ($p->published_at?->isFuture())<span class="tag tag--warn">Terjadwal</span>
                            @else<span class="tag tag--on">Terbit</span>@endif
                        </td>
                        <td>{{ $p->views }}</td>
                        <td class="actions">
                            @if ($p->is_published)<a href="{{ route('posts.show', $p) }}" target="_blank" class="btn btn--ghost btn--sm">Lihat</a>@endif
                            <form method="post" action="{{ route('admin.posts.destroy', $p) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('delete')<button class="btn btn--danger btn--sm">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="sub">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $posts->links() }}
@endsection
