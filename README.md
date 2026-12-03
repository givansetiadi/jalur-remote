# Remote Kerja

Landing page statis: roadmap 7 langkah jadi remote worker, profesi remote, panduan,
tempat cari kerja, cek loker palsu, review CV, dan lapak produk digital (pembayaran lewat **lynk.id**).

Hanya HTML + CSS + sedikit JavaScript. **Tidak perlu PHP, database, atau build.**

## Isi folder

| Folder | Isi | Diupload ke hosting? |
|---|---|---|
| `site/` | Situs siap tayang | **Ya**, isinya saja |
| `ebooks/` | Sumber & PDF ebook, Starter Kit, bahan lynk.id | **Jangan**, berisi file berbayar |
| `DEPLOY.md` | Cara pasang di subdomain | Tidak |

## Struktur `site/`

```
site/
├── index.html                 Beranda (roadmap 7 step)
├── jalur/                     Profesi remote (+ 1 folder per profesi)
├── belajar/                   Panduan (+ 1 folder per artikel)
├── lapak/                     Produk (+ 1 folder per produk)
├── loker/                     Tempat cari kerja
├── cek-loker-palsu/           Alat cek penipuan (jalan di browser)
├── review-cv/                 Layanan review CV (WhatsApp)
├── 404.html                   Halaman tidak ditemukan
├── sitemap.xml, robots.txt
├── css/site.css               Semua gaya
└── images/                    Logo & foto hero
```

Setiap halaman ada di `nama-folder/index.html`, jadi alamatnya rapi: `/belajar/`, `/lapak/starter-kit-cv-remote/`.

## Mengubah isi

Edit langsung file HTML-nya dengan editor teks (VS Code), lalu upload ulang file yang berubah.

| Mau mengubah | Buka file |
|---|---|
| Link lynk.id produk | `site/lapak/<produk>/index.html`, juga kartu produk di `site/index.html` dan `site/lapak/index.html`. Cari `lynk.id/ivansetiadi` |
| Teks hero beranda | `site/index.html`, bagian `<section class="hero">` |
| Daftar tempat cari kerja | `site/loker/index.html` |
| Warna & tampilan | `site/css/site.css` |
| Kontak (Threads, Instagram, WA) | Bagian `<footer>` di setiap halaman |

Tips: di VS Code, **Ctrl+Shift+H** (cari & ganti di semua file) untuk mengubah teks yang sama di banyak halaman sekaligus,
misalnya link Threads atau email kontak.

## Menambah artikel atau produk

Salin folder yang mirip (misalnya `site/belajar/<artikel-lama>/`), ganti nama folder dan isinya,
lalu tambahkan kartunya di halaman daftar (`site/belajar/index.html` atau `site/lapak/index.html`)
dan satu baris `<url>` di `site/sitemap.xml`.

Kartu artikel di `site/belajar/index.html` punya `data-cat` (kategori) dan `data-q` (kata untuk pencarian, huruf kecil).
Filter kategori dan pencarian di halaman Panduan membaca dua atribut ini.

## Coba di komputer

Buka folder `site/` di VS Code, lalu jalankan ekstensi **Live Server**. Atau lewat terminal:
```
cd site
python -m http.server 8080
```
Buka http://localhost:8080. Jangan membuka `index.html` dengan dua klik: tautannya memakai alamat `/...`
yang hanya jalan lewat server.

## Riwayat

Sebelumnya situs ini dibuat dengan Laravel (admin, database). Versi itu masih ada di riwayat git,
commit `25dac6c`, kalau suatu saat dibutuhkan lagi.
