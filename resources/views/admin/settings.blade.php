@extends('layouts.admin')
@section('title', 'Pengaturan')

@section('content')
    <div class="main-head"><h1>Pengaturan situs</h1></div>

    @php
        $fields = [
            'Identitas' => [
                ['site_name', 'Nama situs', 'text', 'Remote Kerja'],
                ['tagline', 'Tagline', 'text', 'Teman belajar & cari kerja remote'],
            ],
            'Beranda' => [
                ['hero_title', 'Judul besar', 'text', 'Kata "dari mana saja" otomatis diberi sorotan'],
                ['hero_subtitle', 'Kalimat pembuka', 'textarea', ''],
                ['hero_quote', 'Kutipan di bawah kalimat pembuka', 'text', 'Kosongkan untuk menyembunyikan'],
            ],
            'Lapak & sosial media' => [
                ['lynk_url', 'Link toko lynk.id', 'url', 'https://lynk.id/namakamu'],
                ['threads_url', 'Threads', 'url', 'https://www.threads.net/@namakamu'],
                ['instagram_url', 'Instagram', 'url', 'https://instagram.com/namakamu'],
                ['whatsapp_url', 'Saluran WhatsApp', 'url', 'https://whatsapp.com/channel/...'],
                ['contact_email', 'Email kontak', 'email', 'halo@domainkamu.com'],
            ],
            'Surat dari pendiri (tampil di beranda bila diisi)' => [
                ['founder_name', 'Nama kamu', 'text', 'Ivan'],
                ['founder_role', 'Peran / latar belakang', 'text', 'Pendiri Remote Kerja · kerja remote sejak 2021'],
                ['founder_note', 'Isi surat (pisahkan paragraf dengan baris kosong)', 'textarea', ''],
            ],
        ];
    @endphp

    <form method="post" action="{{ route('admin.settings.update') }}" style="display:grid;gap:16px;max-width:760px">
        @csrf @method('put')
        @foreach ($fields as $group => $items)
            <div class="card" style="display:grid;gap:14px">
                <h2 style="margin:0">{{ $group }}</h2>
                @foreach ($items as [$key, $label, $type, $placeholder])
                    <div class="field">
                        <label for="{{ $key }}">{{ $label }}</label>
                        @if ($type === 'textarea')
                            <textarea id="{{ $key }}" name="{{ $key }}" style="min-height:80px;font-family:inherit">{{ old($key, $values[$key] ?? '') }}</textarea>
                        @else
                            <input type="{{ $type }}" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" placeholder="{{ $placeholder }}">
                        @endif
                        @error($key)<div class="error">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>
        @endforeach
        <div><button class="btn">Simpan pengaturan</button></div>
    </form>
@endsection
