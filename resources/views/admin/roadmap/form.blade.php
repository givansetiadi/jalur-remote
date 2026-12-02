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
                    <label for="title">Judul</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $step->title) }}" required placeholder="Kenali dirimu">
                    @error('title')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="label">Label kecil</label>
                    <input type="text" id="label" name="label" value="{{ old('label', $step->label) }}" required placeholder="Self Discovery">
                </div>
            </div>
            <div class="field">
                <label for="goal">Tujuan (satu kalimat)</label>
                <input type="text" id="goal" name="goal" value="{{ old('goal', $step->goal) }}" maxlength="300" required>
                @error('goal')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="points">Poin (satu per baris)</label>
                <textarea id="points" name="points" style="min-height:160px;font-family:inherit">{{ old('points', $points) }}</textarea>
                <div class="hint">Buat singkat, cukup satu baris per poin. Idealnya 3-4 poin.</div>
            </div>
            <div class="field">
                <label for="output">Hasil step ini</label>
                <input type="text" id="output" name="output" value="{{ old('output', $step->output) }}" required placeholder="Tahu arah karier">
            </div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $step->is_published))> Tayangkan step ini</label>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>
            <div class="card">
                <div class="hint" style="font-size:.85rem;color:var(--soft)">Untuk menampilkan produk di step ini, buka <a href="{{ route('admin.products.index') }}">Produk Lapak</a> lalu pilih "Tampil di roadmap".</div>
            </div>
        </div>
    </form>
@endsection
