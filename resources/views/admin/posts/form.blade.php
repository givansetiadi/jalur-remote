@extends('layouts.admin')
@use('App\Support\Options')
@section('title', $post->exists ? 'Edit artikel' : 'Artikel baru')

@section('content')
    <div class="main-head">
        <h1>{{ $post->exists ? 'Edit artikel' : 'Artikel baru' }}</h1>
        <div style="display:flex;gap:8px">
            @if ($post->exists && $post->is_published)<a href="{{ route('posts.show', $post) }}" target="_blank" class="btn btn--ghost">Lihat di situs ↗</a>@endif
            <a href="{{ route('admin.posts.index') }}" class="btn btn--ghost">← Kembali</a>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="form">
        @csrf
        @if ($post->exists) @method('put') @endif

        <div class="card">
            <div class="field">
                <label for="title">Judul</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>
                @error('title')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="excerpt">Ringkasan</label>
                <input type="text" id="excerpt" name="excerpt" value="{{ old('excerpt', $post->excerpt) }}" maxlength="300" placeholder="1–2 kalimat, tampil di kartu artikel & Google">
                @error('excerpt')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="body">Isi artikel</label>
                <textarea id="body" name="body" class="tall" required>{{ old('body', $post->body) }}</textarea>
                @error('body')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="md-help">
                Markdown: <code>## Subjudul</code> · <code>**tebal**</code> · <code>- poin</code> · <code>1. langkah</code> · <code>&gt; kutipan</code> · <code>[teks](https://link)</code> · <code>![gambar](https://link-gambar)</code>
            </div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> Terbitkan</label>
                <div class="field">
                    <label for="published_at">Tanggal terbit</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
                    <div class="hint">Isi tanggal depan untuk menjadwalkan.</div>
                </div>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>
            <div class="card">
                <div class="field">
                    <label for="category">Kategori</label>
                    <select id="category" name="category">@foreach (Options::POST_CATEGORIES as $k => $l)<option value="{{ $k }}" @selected(old('category', $post->category) === $k)>{{ $l }}</option>@endforeach</select>
                </div>
                <div class="field">
                    <label for="cover">Gambar sampul</label>
                    @if ($post->cover_url)
                        <img src="{{ $post->cover_url }}" alt="" class="thumb">
                        <label class="check" style="margin-bottom:8px"><input type="checkbox" name="remove_cover" value="1"> Hapus gambar</label>
                    @endif
                    <input type="file" id="cover" name="cover" accept="image/*">
                    <div class="hint">Rasio 16:9, maks 2 MB.</div>
                    @error('cover')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="otomatis dari judul">
                </div>
            </div>
        </div>
    </form>
@endsection
