@extends('layouts.admin')
@section('title', $product->exists ? 'Edit produk' : 'Produk baru')

@section('content')
    <div class="main-head">
        <h1>{{ $product->exists ? 'Edit produk' : 'Produk baru' }}</h1>
        <div style="display:flex;gap:8px">
            @if ($product->exists)<a href="{{ route('products.show', $product) }}" target="_blank" class="btn btn--ghost">Lihat di situs ↗</a>@endif
            <a href="{{ route('admin.products.index') }}" class="btn btn--ghost">← Kembali</a>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="form">
        @csrf
        @if ($product->exists) @method('put') @endif

        <div class="card">
            <div class="field">
                <label for="name">Nama produk</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required placeholder="Starter Kit CV Remote">
                @error('name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="tagline">Tagline</label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $product->tagline) }}" placeholder="Satu kalimat: masalah apa yang diselesaikan">
            </div>
            <div class="field">
                <label for="lynk_url">Link produk di lynk.id</label>
                <input type="url" id="lynk_url" name="lynk_url" value="{{ old('lynk_url', $product->lynk_url) }}" placeholder="https://lynk.id/namakamu/nama-produk">
                <div class="hint">Kosongkan untuk mengarah ke link toko lynk.id di Pengaturan.</div>
                @error('lynk_url')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="features_text">Isi paket (satu per baris)</label>
                <textarea id="features_text" name="features_text" placeholder="10 template CV ATS (Word & Google Docs)&#10;5 template cover letter bahasa Inggris">{{ old('features_text', implode("\n", $product->features ?? [])) }}</textarea>
            </div>
            <div class="field">
                <label for="description">Deskripsi lengkap</label>
                <textarea id="description" name="description" class="tall">{{ old('description', $product->description) }}</textarea>
                <div class="md-help">Markdown: <code>## Subjudul</code> · <code>**tebal**</code> · <code>- poin</code> · <code>&gt; testimoni</code></div>
            </div>
        </div>

        <div style="display:grid;gap:16px">
            <div class="card">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published))> Tampilkan di lapak</label>
                <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> ★ Jadikan unggulan</label>
                <div class="hint" style="margin-top:-8px;font-size:.8rem;color:var(--muted)">Produk unggulan tampil besar di beranda dan di samping artikel/loker.</div>
                <button class="btn" style="justify-content:center">Simpan</button>
            </div>
            <div class="card">
                <div class="row">
                    <div class="field">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" id="price" name="price" min="0" step="1000" value="{{ old('price', $product->price ?? 0) }}" required>
                        @error('price')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="compare_price">Harga coret</label>
                        <input type="number" id="compare_price" name="compare_price" min="0" step="1000" value="{{ old('compare_price', $product->compare_price) }}">
                    </div>
                </div>
                <div class="hint" style="margin-top:-8px;font-size:.8rem;color:var(--muted)">Harga 0 tampil sebagai "Gratis".</div>
                <div class="field">
                    <label for="badge">Label</label>
                    <input type="text" id="badge" name="badge" value="{{ old('badge', $product->badge) }}" maxlength="30" placeholder="Terlaris / Baru / Gratis">
                </div>
                <div class="field">
                    <label for="data_date">Tanggal data digenerate</label>
                    <input type="date" id="data_date" name="data_date" value="{{ old('data_date', $product->data_date?->format('Y-m-d')) }}">
                    <div class="hint" style="font-size:.8rem;color:var(--muted)">Untuk produk berisi data (mis. Loker IT Desember 2026). Produk yang diisi tanggal ini otomatis tampil di halaman Loker. Kosongkan bila tidak perlu.</div>
                </div>
                <div class="field">
                    <label for="roadmap_step">Tampil di roadmap</label>
                    <select id="roadmap_step" name="roadmap_step">
                        <option value="">— Tidak ditempel —</option>
                        @foreach (\App\Models\RoadmapStep::orderBy('number')->get() as $s)
                            <option value="{{ $s->number }}" @selected((string) old('roadmap_step', $product->roadmap_step) === (string) $s->number)>Step {{ $s->code }} · {{ $s->label }}</option>
                        @endforeach
                    </select>
                    <div class="hint">Produk muncul sebagai "lapak" di step ini pada halaman utama.</div>
                </div>
                <div class="field">
                    <label for="sort_order">Urutan tampil</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}">
                    <div class="hint">Angka kecil tampil lebih dulu.</div>
                </div>
                <div class="field">
                    <label for="photo">Gambar produk</label>
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="" class="thumb">
                        <label class="check" style="margin-bottom:8px"><input type="checkbox" name="remove_photo" value="1"> Hapus gambar</label>
                    @endif
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <div class="hint">Rasio 4:3, maks 2 MB.</div>
                    @error('photo')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="otomatis dari nama">
                </div>
            </div>
        </div>
    </form>
@endsection
