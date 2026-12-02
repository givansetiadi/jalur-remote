@extends('layouts.admin')
@section('title', 'Testimoni')

@section('content')
    <div class="main-head">
        <h1>Testimoni</h1>
        <a href="{{ route('admin.testimonials.create') }}" class="btn">+ Testimoni baru</a>
    </div>
    <p style="color:var(--soft);margin-top:-8px">Bagian testimoni di beranda baru muncul setelah ada minimal satu testimoni yang tayang. Pakai hanya testimoni asli dan minta izin orangnya.</p>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Urutan</th><th>Nama</th><th>Kutipan</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($testimonials as $t)
                    <tr>
                        <td>{{ $t->sort_order }}</td>
                        <td><a href="{{ route('admin.testimonials.edit', $t) }}"><b>{{ $t->name }}</b></a><div class="sub">{{ $t->outcome }}</div></td>
                        <td>{{ \Illuminate\Support\Str::limit($t->quote, 90) }}</td>
                        <td>@if ($t->is_published)<span class="tag tag--on">Tayang</span>@else<span class="tag">Disembunyikan</span>@endif</td>
                        <td class="actions">
                            <form method="post" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Hapus testimoni ini?')">@csrf @method('delete')<button class="btn btn--danger btn--sm">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="sub">Belum ada testimoni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
