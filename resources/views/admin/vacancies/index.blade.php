@extends('layouts.admin')
@section('title', 'Loker')

@section('content')
    <div class="main-head">
        <h1>Loker</h1>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <form class="search" method="get"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari posisi / perusahaan"></form>
            <a href="{{ route('admin.vacancies.create') }}" class="btn">+ Loker baru</a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Posisi</th><th>Bidang</th><th>Status</th><th>Deadline</th><th>Klik</th><th></th></tr></thead>
            <tbody>
                @forelse ($vacancies as $v)
                    <tr>
                        <td><a href="{{ route('admin.vacancies.edit', $v) }}"><b>{{ $v->title }}</b></a><div class="sub">{{ $v->company }} · {{ $v->scope_label }}</div></td>
                        <td>{{ $v->category_label }}<div class="sub">{{ $v->level_label }}</div></td>
                        <td>
                            @if (! $v->is_published)<span class="tag">Draf</span>
                            @elseif ($v->is_closed)<span class="tag tag--off">Tutup</span>
                            @else<span class="tag tag--on">Tayang</span>@endif
                            @if ($v->is_verified)<span class="tag tag--on">✓ Dicek</span>@else<span class="tag tag--warn">Belum dicek</span>@endif
                        </td>
                        <td>{{ $v->deadline?->translatedFormat('j M Y') ?? '–' }}</td>
                        <td>{{ $v->clicks }}</td>
                        <td class="actions">
                            <a href="{{ route('vacancies.show', $v) }}" target="_blank" class="btn btn--ghost btn--sm">Lihat</a>
                            <a href="{{ route('admin.vacancies.create', ['dari' => $v->slug]) }}" class="btn btn--ghost btn--sm" title="Buat loker baru dari salinan ini">Duplikat</a>
                            <form method="post" action="{{ route('admin.vacancies.destroy', $v) }}" onsubmit="return confirm('Hapus loker ini?')">@csrf @method('delete')<button class="btn btn--danger btn--sm">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="sub">Belum ada loker.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $vacancies->links() }}
@endsection
