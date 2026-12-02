@extends('layouts.admin')
@section('title', 'Pelanggan')

@section('content')
    <div class="main-head">
        <h1>Pelanggan email <span style="color:var(--muted);font-weight:600">({{ $subscribers->total() }})</span></h1>
        <a href="{{ route('admin.subscribers.export') }}" class="btn">⬇ Unduh CSV</a>
    </div>
    <p style="color:var(--soft);margin-top:-8px">Orang yang mendaftar lewat formulir "Gabung gratis". Unduh CSV untuk diimpor ke layanan email (Mailchimp, Brevo, dll.).</p>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Email</th><th>Nama</th><th>Posisi saat ini</th><th>Daftar</th><th></th></tr></thead>
            <tbody>
                @forelse ($subscribers as $s)
                    <tr>
                        <td>{{ $s->email }}</td>
                        <td>{{ $s->name ?: '–' }}</td>
                        <td>{{ $s->interest ? $s->interest_label : '–' }}</td>
                        <td>{{ $s->created_at->translatedFormat('j M Y') }}</td>
                        <td class="actions">
                            <form method="post" action="{{ route('admin.subscribers.destroy', $s) }}" onsubmit="return confirm('Hapus pelanggan ini?')">@csrf @method('delete')<button class="btn btn--danger btn--sm">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="sub">Belum ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $subscribers->links() }}
@endsection
