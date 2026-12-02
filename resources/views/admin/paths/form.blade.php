@extends('layouts.admin')
@use('App\Support\Options')
@section('title', $path->exists ? 'Edit jalur' : 'Jalur baru')

@section('content')
    <div class="main-head">
        <h1>{{ $path->exists ? 'Edit jalur belajar' : 'Jalur belajar baru' }}</h1>
        <div style="display:flex;gap:8px">
            @if ($path->exists)<a href="{{ route('paths.show', $path) }}" target="_blank" class="btn btn--ghost">Lihat di situs ↗</a>@endif
            <a href="{{ route('admin.paths.index') }}" class="btn btn--ghost">← Kembali</a>
        </div>
    </div>

    <form method="post" action="{{ $path->exists ? route('admin.paths.update', $path) : route('admin.paths.store') }}" class="form">
        @csrf
        @if ($path->exists) @method('put') @endif

        <div class="card">
            <div class="row" style="grid-template-columns:220px 1fr">
                <div class="field">
                    <label for="icon">Ikon</label>
                    <select id="icon" name="icon">
                        @foreach (\App\Support\Icon::PATH_CHOICES as $k => $l)<option value="{{ $k }}" @selected(old('icon', $path->icon) === $k)>{{ $l }}</option>@endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="title">Nama profesi</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $path->title) }}" required placeholder="Customer Support Remote">
                    @error('title')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="field">
                <label for="summary">Ringkasan</label>
                <input type="text" id="summary" name="summary" value="{{ old('summary', $path->summary) }}" maxlength="300" required>
                @error('summary')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="steps">Langkah-langkah</label>
                <textarea id="steps" name="steps" class="tall" required>{{ old('steps', $path->steps) }}</textarea>
                @error('steps')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="md-help">
                Setiap baris yang diawali <code>## </code> menjadi <b>satu langkah</b> (judul halte di peta rute). Tulis penjelasan di bawahnya.<br>
                Di dalam langkah boleh pakai <code>- poin</code>, <code>**tebal**</code>, dan <code>[Nama sumber](https://link)</code> untuk sumber belajar.
            </div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $path->is_published))> Tayangkan</label>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>
            <div class="card">
                <div class="field">
                    <label for="difficulty">Level</label>
                    <select id="difficulty" name="difficulty">@foreach (Options::DIFFICULTIES as $k => $l)<option value="{{ $k }}" @selected(old('difficulty', $path->difficulty) === $k)>{{ $l }}</option>@endforeach</select>
                </div>
                <div class="field">
                    <label for="duration_text">Perkiraan waktu belajar</label>
                    <input type="text" id="duration_text" name="duration_text" value="{{ old('duration_text', $path->duration_text) }}" placeholder="4–6 minggu">
                </div>
                <div class="field">
                    <label for="salary_text">Kisaran penghasilan</label>
                    <input type="text" id="salary_text" name="salary_text" value="{{ old('salary_text', $path->salary_text) }}" placeholder="Rp4–8 jt / $400–900">
                </div>
                <div class="field">
                    <label for="product_id">Produk yang direkomendasikan</label>
                    <select id="product_id" name="product_id">
                        <option value="">— Tidak ada —</option>
                        @foreach ($products as $p)<option value="{{ $p->id }}" @selected((string) old('product_id', $path->product_id) === (string) $p->id)>{{ $p->name }}</option>@endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="sort_order">Urutan tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $path->sort_order ?? 0) }}">
                </div>
                <div class="field">
                    <label for="slug">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $path->slug) }}" placeholder="otomatis dari nama">
                </div>
            </div>
        </div>
    </form>
@endsection
