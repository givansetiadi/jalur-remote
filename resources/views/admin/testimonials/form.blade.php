@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit testimoni' : 'Testimoni baru')

@section('content')
    <div class="main-head">
        <h1>{{ $testimonial->exists ? 'Edit testimoni' : 'Testimoni baru' }}</h1>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn--ghost">← Kembali</a>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="form">
        @csrf
        @if ($testimonial->exists) @method('put') @endif

        <div class="card">
            <div class="row">
                <div class="field">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $testimonial->name) }}" required placeholder="Rina A.">
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="outcome">Hasil / posisi sekarang</label>
                    <input type="text" id="outcome" name="outcome" value="{{ old('outcome', $testimonial->outcome) }}" placeholder="Customer Support di startup Singapura">
                </div>
            </div>
            <div class="field">
                <label for="quote">Kutipan</label>
                <textarea id="quote" name="quote" style="font-family:inherit" maxlength="600" required>{{ old('quote', $testimonial->quote) }}</textarea>
                @error('quote')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published))> Tayangkan</label>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>
            <div class="card">
                <div class="field">
                    <label for="photo_file">Foto (opsional)</label>
                    @if ($testimonial->photo_url)
                        <img src="{{ $testimonial->photo_url }}" alt="" class="thumb" style="max-width:120px">
                        <label class="check" style="margin-bottom:8px"><input type="checkbox" name="remove_photo" value="1"> Hapus foto</label>
                    @endif
                    <input type="file" id="photo_file" name="photo_file" accept="image/*">
                    <div class="hint">Persegi, maks 1 MB. Tanpa foto, inisial nama yang tampil.</div>
                </div>
                <div class="field">
                    <label for="sort_order">Urutan</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
                </div>
            </div>
        </div>
    </form>
@endsection
