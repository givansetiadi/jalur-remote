# Remote Kerja

Situs teman belajar & cari kerja remote: loker remote yang dicek, jalur belajar per profesi, artikel,
alat cek loker palsu, dan lapak produk digital yang pembayarannya lewat **lynk.id**.

Laravel 13 + Blade. **Tanpa build npm**: CSS ada di `public/css/`, jadi deploy cukup `git pull`.

## Halaman

| URL | Isi |
|---|---|
| `/` | Beranda: hero, loker terbaru, jalur belajar, produk unggulan, artikel, FAQ, form gabung email |
| `/loker` | Daftar loker remote + filter (bidang, level, lokal/luar, tipe, tanpa wajib Inggris) |
| `/loker/{slug}` | Detail loker. Tombol lamar lewat `/loker/{slug}/lamar` (klik dihitung) |
| `/jalur`, `/jalur/{slug}` | Jalur belajar per profesi, digambar sebagai peta rute |
| `/belajar`, `/belajar/{slug}` | Artikel per kategori |
| `/lapak`, `/lapak/{slug}` | Produk. Tombol beli lewat `/lapak/{slug}/beli` → diteruskan ke lynk.id (klik dihitung) |
| `/cek-loker-palsu` | Alat cek penipuan 10 pertanyaan (jalan di browser, tidak menyimpan data) |
| `/sitemap.xml` | Untuk Google Search Console |
| `/admin` | Panel admin |

## Panel admin

- **Loker**: tambah, edit, duplikat (biar cepat posting loker mirip), jadwal tayang, deadline (lewat deadline = otomatis hilang), centang "sudah dicek".
- **Artikel**: tulis pakai Markdown, gambar sampul, jadwal terbit.
- **Jalur Belajar**: setiap baris `## Judul` = satu langkah di peta rute. Bisa ditautkan ke satu produk.
- **Produk Lapak**: harga, harga coret, label, isi paket (satu per baris), link produk lynk.id, satu produk unggulan.
- **Pelanggan**: email dari form "Gabung gratis", bisa diunduh CSV untuk Mailchimp/Brevo.
- **Pengaturan**: nama situs, tagline, teks hero, link toko lynk.id, Threads, Instagram, saluran WhatsApp, email.

Dashboard menampilkan produk paling banyak diklik, loker paling banyak dilamar, dan artikel paling dibaca.

## Jalankan di komputer

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # isi awal: 4 produk, 5 jalur belajar, 4 artikel (+ 8 loker CONTOH di mode local)
php artisan storage:link
php artisan admin:buat emailkamu@contoh.com
php artisan serve
```

Buka http://localhost:8000 dan http://localhost:8000/admin.

## Deploy ke server

1. Siapkan database MySQL, lalu isi `.env`:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainkamu.com
   DB_CONNECTION=mysql
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   ```
2. Jalankan:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --class=StarterContentSeeder --force
   php artisan storage:link
   php artisan admin:buat emailkamu@contoh.com
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
3. Arahkan document root web server ke folder `public/`.

Update berikutnya: `git pull && php artisan migrate --force && php artisan optimize`.

> `admin:buat` tanpa `--password` membuat password acak dan menampilkannya sekali. Jalankan lagi untuk reset password.

## Catatan konten

- Loker contoh (`DemoVacancySeeder`) memakai perusahaan fiktif dan hanya dibuat saat `APP_ENV=local`.
  Hapus: `php artisan tinker --execute="App\Models\Vacancy::where('source','Data contoh')->delete()"`
- Deskripsi produk awal adalah draf. Sesuaikan dengan isi file yang benar-benar kamu jual sebelum tayang.
- Jangan menjual atau menampilkan kontak pribadi HRD (UU PDP). Cukup link lamaran resmi.

## Tes

```bash
php artisan test
```
