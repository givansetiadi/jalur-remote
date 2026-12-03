# Deploy Remote Kerja ke Subdomain (Hostinger)

Situs ini statis (HTML + CSS). Tidak perlu PHP, database, SSH, atau Composer.
Contoh subdomain: **`remotekerja.queenovatech.com`**. Ganti `remotekerja` dengan nama yang kamu mau.

> Kalau memakai nama subdomain lain, ganti juga alamatnya di `site/sitemap.xml`, `site/robots.txt`,
> dan tag `canonical` / `og:url` di setiap halaman. Di VS Code: **Ctrl+Shift+H**, cari
> `remotekerja.queenovatech.com`, ganti dengan alamat barumu.

---

## Bagian A · Sekali saja

### 1. Buat subdomain

1. hPanel → **Websites** → pilih `queenovatech.com` → **Domains → Subdomains**.
2. Isi nama subdomain: `remotekerja`.
3. Biarkan folder bawaan (biasanya `public_html/remotekerja`). Klik **Create**.
4. Tunggu beberapa menit sampai aktif.

### 2. Pasang SSL (https)

1. hPanel → **Security → SSL**.
2. Pilih `remotekerja.queenovatech.com` → **Install SSL** (gratis).
3. Tunggu sampai statusnya **Active** (bisa sampai 1 jam).

### 3. Upload isi folder `site/`

1. Di komputer, buka folder `D:\project\remote-kerja\site`.
2. Pilih **semua isinya** (bukan foldernya), klik kanan → **Kirim ke → Folder terkompresi (zip)**.
   Beri nama `site.zip`.
3. hPanel → **Files → File Manager** → masuk ke folder `public_html/remotekerja`.
4. Hapus file bawaan kalau ada (misalnya `default.php` atau `index.php`).
5. Klik **Upload** → pilih `site.zip`.
6. Klik kanan `site.zip` → **Extract** → ke folder yang sama (`public_html/remotekerja`).
7. Hapus `site.zip`.

Setelah itu, isi `public_html/remotekerja` harus langsung berisi `index.html`, `css/`, `images/`, `belajar/`, dst.
**Bukan** `public_html/remotekerja/site/index.html`.

### 4. Cek file `.htaccess`

File `site/.htaccess` sudah disiapkan: menampilkan halaman 404 Remote Kerja dan memaksa https.
Di File Manager, aktifkan **Settings → Show hidden files**, lalu pastikan `.htaccess` ada di
`public_html/remotekerja`. Kalau tidak ikut terupload, upload file itu terpisah.

### 5. Cek situsnya

- `https://remotekerja.queenovatech.com` → beranda
- `https://remotekerja.queenovatech.com/lapak/` → klik tombol Beli, harus membuka lynk.id
- `https://remotekerja.queenovatech.com/belajar/#cv` → hanya artikel CV yang tampil
- `https://remotekerja.queenovatech.com/halaman-asal` → halaman 404 Remote Kerja

### 6. Daftarkan ke Google (opsional)

Google Search Console → tambahkan properti `https://remotekerja.queenovatech.com` →
menu **Sitemaps** → isi `sitemap.xml` → Submit.

---

## Bagian B · Setiap kali ada perubahan

1. Edit file di folder `site/` (lihat README.md).
2. Upload ulang **hanya file yang berubah** ke folder yang sama di File Manager (timpa file lama).
   Kalau banyak yang berubah, ulangi langkah 3 (zip + extract, timpa semua).
3. Buka situsnya. Kalau tampilan lama masih muncul, tekan **Ctrl+F5**.

---

## Penting

- **Jangan upload folder `ebooks/`.** Isinya PDF berbayar. Yang diupload hanya isi `site/`.
- Repo GitHub sebaiknya tetap **privat** karena folder `ebooks/` ikut tersimpan di sana.
- Alternatif hosting gratis: Cloudflare Pages atau Netlify. Pilih folder `site/` sebagai folder publik,
  tanpa perintah build.
