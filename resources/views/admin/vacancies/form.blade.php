@extends('layouts.admin')
@use('App\Support\Options')
@section('title', $vacancy->exists ? 'Edit loker' : 'Loker baru')

@section('content')
    <div class="main-head">
        <h1>{{ $vacancy->exists ? 'Edit loker' : 'Loker baru' }}</h1>
        <div style="display:flex;gap:8px">
            @if ($vacancy->exists)<a href="{{ route('vacancies.show', $vacancy) }}" target="_blank" class="btn btn--ghost">Lihat di situs ↗</a>@endif
            <a href="{{ route('admin.vacancies.index') }}" class="btn btn--ghost">← Kembali</a>
        </div>
    </div>

    <form method="post" action="{{ $vacancy->exists ? route('admin.vacancies.update', $vacancy) : route('admin.vacancies.store') }}" class="form">
        @csrf
        @if ($vacancy->exists) @method('put') @endif

        <div class="card">
            <div class="row">
                <div class="field">
                    <label for="title">Posisi</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $vacancy->title) }}" required placeholder="Customer Support (Remote)">
                    @error('title')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="company">Perusahaan</label>
                    <input type="text" id="company" name="company" value="{{ old('company', $vacancy->company) }}" required>
                    @error('company')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label for="apply_url">Link lamar (resmi)</label>
                    <input type="url" id="apply_url" name="apply_url" value="{{ old('apply_url', $vacancy->apply_url) }}" required placeholder="https://perusahaan.com/karir/...">
                    @error('apply_url')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="company_url">Situs perusahaan</label>
                    <input type="url" id="company_url" name="company_url" value="{{ old('company_url', $vacancy->company_url) }}" placeholder="https://perusahaan.com">
                    @error('company_url')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="field">
                <label for="description">Deskripsi pekerjaan</label>
                <textarea id="description" name="description" required>{{ old('description', $vacancy->description) }}</textarea>
                @error('description')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="requirements">Kualifikasi</label>
                <textarea id="requirements" name="requirements" placeholder="- Bisa bahasa Inggris dasar&#10;- Punya laptop & internet stabil">{{ old('requirements', $vacancy->requirements) }}</textarea>
                @error('requirements')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="md-help">Mendukung Markdown: <code>- poin</code> untuk daftar, <code>**tebal**</code>, <code>[teks](https://link)</code>.</div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $vacancy->is_published))> Tayangkan</label>
                <label class="check"><input type="checkbox" name="is_verified" value="1" @checked(old('is_verified', $vacancy->is_verified))> ✓ Sudah dicek ke sumber resmi</label>
                <div class="field">
                    <label for="verified_note">Catatan pengecekan</label>
                    <input type="text" id="verified_note" name="verified_note" value="{{ old('verified_note', $vacancy->verified_note) }}" placeholder="Dicek di halaman karier resmi, 2 Des">
                </div>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>

            <div class="card">
                <div class="field">
                    <label for="category">Bidang</label>
                    <select id="category" name="category">@foreach (Options::JOB_CATEGORIES as $k => $l)<option value="{{ $k }}" @selected(old('category', $vacancy->category) === $k)>{{ $l }}</option>@endforeach</select>
                </div>
                <div class="field">
                    <label for="level">Level</label>
                    <select id="level" name="level">@foreach (Options::LEVELS as $k => $l)<option value="{{ $k }}" @selected(old('level', $vacancy->level) === $k)>{{ $l }}</option>@endforeach</select>
                </div>
                <div class="field">
                    <label for="job_type">Tipe kerja</label>
                    <select id="job_type" name="job_type">@foreach (Options::JOB_TYPES as $k => $l)<option value="{{ $k }}" @selected(old('job_type', $vacancy->job_type) === $k)>{{ $l }}</option>@endforeach</select>
                </div>
                <div class="field">
                    <label for="scope">Asal perusahaan</label>
                    <select id="scope" name="scope">@foreach (Options::SCOPES as $k => $l)<option value="{{ $k }}" @selected(old('scope', $vacancy->scope) === $k)>{{ $l }}</option>@endforeach</select>
                </div>
                <label class="check"><input type="checkbox" name="english_required" value="1" @checked(old('english_required', $vacancy->english_required))> Wajib bahasa Inggris</label>
                <div class="field">
                    <label for="salary_text">Gaji</label>
                    <input type="text" id="salary_text" name="salary_text" value="{{ old('salary_text', $vacancy->salary_text) }}" placeholder="Rp5–7 juta/bulan atau $800/bulan">
                </div>
                <div class="field">
                    <label for="source">Sumber</label>
                    <input type="text" id="source" name="source" value="{{ old('source', $vacancy->source) }}" placeholder="Situs karier resmi / LinkedIn">
                </div>
                <div class="field">
                    <label for="deadline">Batas lamar</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $vacancy->deadline?->format('Y-m-d')) }}">
                    <div class="hint">Setelah lewat, loker otomatis hilang dari daftar.</div>
                </div>
                <div class="field">
                    <label for="published_at">Tanggal tayang</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $vacancy->published_at?->format('Y-m-d\TH:i')) }}">
                    <div class="hint">Kosongkan untuk sekarang. Isi tanggal depan untuk menjadwalkan.</div>
                </div>
                <div class="field">
                    <label for="slug">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $vacancy->slug) }}" placeholder="otomatis dari posisi">
                </div>
            </div>
        </div>
    </form>
@endsection
