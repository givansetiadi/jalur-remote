@extends('layouts.admin')
@section('title', 'Step '.$step->code)

@section('content')
    <div class="main-head">
        <h1>Step {{ $step->code }} · {{ $step->label }}</h1>
        <div style="display:flex;gap:8px">
            <a href="{{ route('home') }}#step-{{ $step->number }}" target="_blank" class="btn btn--ghost">Lihat di situs ↗</a>
            <a href="{{ route('admin.roadmap.index') }}" class="btn btn--ghost">← Kembali</a>
        </div>
    </div>

    <form method="post" action="{{ route('admin.roadmap.update', $step) }}" class="form">
        @csrf @method('put')

        <div class="card">
            <div class="row">
                <div class="field">
                    <label for="label">Label (nama tahap)</label>
                    <input type="text" id="label" name="label" value="{{ old('label', $step->label) }}" required placeholder="Self Discovery">
                </div>
                <div class="field">
                    <label for="output">Output</label>
                    <input type="text" id="output" name="output" value="{{ old('output', $step->output) }}" required placeholder="Personal Career Direction">
                </div>
            </div>
            <div class="field">
                <label for="title">Judul</label>
                <input type="text" id="title" name="title" value="{{ old('title', $step->title) }}" required>
                @error('title')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="goal">Tujuan</label>
                <textarea id="goal" name="goal" style="min-height:80px;font-family:inherit" required>{{ old('goal', $step->goal) }}</textarea>
            </div>
            <div class="field">
                <label for="description">Penjelasan singkat</label>
                <textarea id="description" name="description" style="min-height:80px;font-family:inherit">{{ old('description', $step->description) }}</textarea>
            </div>
            <div class="field">
                <label for="general">Poin penting (untuk semua profesi)</label>
                <textarea id="general" name="general" class="tall">{{ old('general', $general) }}</textarea>
                <div class="md-help">Setiap baris yang diawali <code>## </code> menjadi <b>satu poin</b> (judulnya). Tulis penjelasan di bawahnya. Di dalam penjelasan boleh pakai <code>**tebal**</code>, <code>- daftar</code>, dan <code>[teks](https://link)</code>.</div>
            </div>
            <div class="field">
                <label for="materials">Materi & resource</label>
                <textarea id="materials" name="materials" class="tall">{{ old('materials', $step->materials) }}</textarea>
                <div class="md-help">Markdown: <code>### Subjudul</code> · <code>- [Nama sumber](https://link) — keterangan</code> · <code>**tebal**</code></div>
            </div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $step->is_published))> Tayangkan step ini</label>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>
            <div class="card">
                <h2 style="margin:0">Poin khusus profesi</h2>
                <div class="hint" style="font-size:.8rem;color:var(--muted)">Tampil sebagai tab profesi di step ini. Format sama: <code>## Judul</code> lalu penjelasan. Kosongkan bila tidak perlu.</div>
                @foreach ($paths as $p)
                    <div class="field">
                        <label for="path-{{ $p->id }}">{{ $p->title }}</label>
                        <textarea id="path-{{ $p->id }}" name="path[{{ $p->id }}]" style="min-height:110px">{{ old('path.'.$p->id, $perPath[$p->id] ?? '') }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
@endsection
