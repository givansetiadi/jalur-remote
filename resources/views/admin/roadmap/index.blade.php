@extends('layouts.admin')
@section('title', 'Roadmap')

@section('content')
    <div class="main-head"><h1>Roadmap 7 step</h1></div>
    <p style="color:var(--soft);margin-top:-8px">Ini isi halaman utama. Untuk menempelkan produk ke sebuah step, buka produk di menu Produk Lapak lalu pilih "Tampil di roadmap".</p>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Step</th><th>Judul</th><th>Output</th><th>Aktivitas</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($steps as $s)
                    <tr>
                        <td><b>{{ $s->code }}</b><div class="sub">{{ $s->label }}</div></td>
                        <td><a href="{{ route('admin.roadmap.edit', $s) }}"><b>{{ $s->title }}</b></a></td>
                        <td>{{ $s->output }}</td>
                        <td>{{ $s->activities_count }}</td>
                        <td>@if ($s->is_published)<span class="tag tag--on">Tayang</span>@else<span class="tag">Disembunyikan</span>@endif</td>
                        <td class="actions"><a href="{{ route('admin.roadmap.edit', $s) }}" class="btn btn--ghost btn--sm">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
