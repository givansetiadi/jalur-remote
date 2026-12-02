@extends('layouts.admin')
@section('title', 'Produk Lapak')

@section('content')
    <div class="main-head">
        <h1>Produk Lapak</h1>
        <a href="{{ route('admin.products.create') }}" class="btn">+ Produk baru</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Urutan</th><th>Produk</th><th>Harga</th><th>Status</th><th>Klik ke lynk</th><th></th></tr></thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>{{ $p->sort_order }}</td>
                        <td><a href="{{ route('admin.products.edit', $p) }}"><b>{{ $p->name }}</b></a><div class="sub">{{ $p->lynk_url ?: 'Link lynk belum diisi (pakai link toko umum)' }}</div></td>
                        <td>{{ $p->price_label }}</td>
                        <td>
                            @if ($p->is_published)<span class="tag tag--on">Tayang</span>@else<span class="tag">Disembunyikan</span>@endif
                            @if ($p->is_featured)<span class="tag tag--warn">★ Unggulan</span>@endif
                        </td>
                        <td>{{ $p->clicks }}</td>
                        <td class="actions">
                            <a href="{{ route('products.show', $p) }}" target="_blank" class="btn btn--ghost btn--sm">Lihat</a>
                            <form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('delete')<button class="btn btn--danger btn--sm">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="sub">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
