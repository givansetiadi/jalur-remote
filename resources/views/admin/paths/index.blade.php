@extends('layouts.admin')
@section('title', 'Jalur Belajar')

@section('content')
    <div class="main-head">
        <h1>Jalur Belajar</h1>
        <a href="{{ route('admin.paths.create') }}" class="btn">+ Jalur baru</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Urutan</th><th>Jalur</th><th>Level</th><th>Langkah</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($paths as $p)
                    <tr>
                        <td>{{ $p->sort_order }}</td>
                        <td><a href="{{ route('admin.paths.edit', $p) }}"><b>{{ $p->icon }} {{ $p->title }}</b></a><div class="sub">{{ \Illuminate\Support\Str::limit($p->summary, 80) }}</div></td>
                        <td>{{ $p->difficulty_label }}</td>
                        <td>{{ count($p->step_list) }}</td>
                        <td>@if ($p->is_published)<span class="tag tag--on">Tayang</span>@else<span class="tag">Draf</span>@endif</td>
                        <td class="actions">
                            <a href="{{ route('paths.show', $p) }}" target="_blank" class="btn btn--ghost btn--sm">Lihat</a>
                            <form method="post" action="{{ route('admin.paths.destroy', $p) }}" onsubmit="return confirm('Hapus jalur ini?')">@csrf @method('delete')<button class="btn btn--danger btn--sm">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="sub">Belum ada jalur belajar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
