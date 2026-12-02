@extends('layouts.site')

@section('content')
    {{-- HERO --}}
    <section class="hero">
        <div class="wrap">
            <div>
                <span class="eyebrow">🌏 {{ $site['tagline'] }}</span>
                <h1>{!! preg_replace('/(dari mana saja)/i', '<em>$1</em>', e($site['hero_title'])) !!}</h1>
                <p class="hero-lead">{{ $site['hero_subtitle'] }}</p>
                <div class="hero-actions">
                    <a href="{{ route('vacancies.index') }}" class="btn btn--primary">Lihat loker remote →</a>
                    <a href="{{ route('paths.index') }}" class="btn btn--ghost">Saya mulai dari nol</a>
                </div>
                <div class="hero-proof">
                    <div><strong>{{ $openCount }}</strong>loker remote terbuka</div>
                    <div><strong>{{ $paths->count() }}</strong>jalur belajar</div>
                    <div><strong>Rp0</strong>untuk mulai belajar</div>
                </div>
            </div>

            <div class="ticket" aria-label="Rute menuju kerja remote">
                <div class="ticket-head"><span>Rute kamu</span><b>Kantor → Mana saja</b></div>
                <div class="ticket-body">
                    <ol class="route">
                        <li><span class="route-dot">1</span><div class="route-title">Pilih profesi remote</div><div class="route-sub">CS, VA, penulis, desainer, sosmed, developer</div></li>
                        <li><span class="route-dot">2</span><div class="route-title">Pelajari skill intinya</div><div class="route-sub">Ikuti jalur belajar gratis, langkah demi langkah</div></li>
                        <li><span class="route-dot">3</span><div class="route-title">Siapkan CV & portofolio</div><div class="route-sub">Format ATS, bahasa Inggris, siap kirim</div></li>
                        <li><span class="route-dot">4</span><div class="route-title">Lamar loker yang asli</div><div class="route-sub">Semua loker dicek, bebas modus penipuan</div></li>
                        <li class="is-final"><span class="route-dot">★</span><div class="route-title">Kerja dari mana saja</div><div class="route-sub">Rumah, kafe, atau kampung halaman</div></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- LOKER TERBARU --}}
    <section class="section section--soft">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Loker remote terbaru</span>
                    <h2>Dikurasi tiap hari, dicek satu per satu.</h2>
                    <p>Kami hanya membagikan loker dengan link lamaran ke situs resmi perusahaan atau platform tepercaya.</p>
                </div>
                <a href="{{ route('vacancies.index') }}" class="btn btn--ghost">Semua loker →</a>
            </div>
            @if ($vacancies->isEmpty())
                <div class="empty"><div class="empty-icon">🔎</div>Loker baru sedang dikurasi. Cek lagi besok, ya!</div>
            @else
                <div class="grid grid-3">
                    @each('partials.vacancy-card', $vacancies, 'vacancy')
                </div>
            @endif
        </div>
    </section>

    {{-- KENAPA DI SINI --}}
    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Bukan sekadar akun loker</span>
                    <h2>Kami temani dari belajar sampai diterima.</h2>
                </div>
            </div>
            <div class="pillars">
                <div class="pillar"><span class="pillar-num">01</span><h3>Loker yang asli</h3><p>Setiap loker dicek ke situs resmi. Yang meminta biaya atau data aneh tidak akan kami bagikan.</p></div>
                <div class="pillar"><span class="pillar-num">02</span><h3>Jalur belajar jelas</h3><p>Bingung mulai dari mana? Pilih profesi, ikuti langkahnya, lengkap dengan sumber belajar gratis.</p></div>
                <div class="pillar"><span class="pillar-num">03</span><h3>Bahan lamaran siap pakai</h3><p>Template CV ATS, cover letter Inggris, dan bank jawaban interview. Tinggal isi, langsung kirim.</p></div>
                <div class="pillar"><span class="pillar-num">04</span><h3>Teman seperjuangan</h3><p>Tips mingguan, cerita sukses, dan curhat bareng di Threads. Cari kerja tidak harus sendirian.</p></div>
            </div>
        </div>
    </section>

    {{-- JALUR BELAJAR --}}
    @if ($paths->isNotEmpty())
        <section class="section section--soft">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Jalur belajar</span>
                        <h2>Mau jadi apa? Pilih rutenya.</h2>
                        <p>Setiap jalur berisi langkah konkret, perkiraan waktu belajar, dan kisaran penghasilan.</p>
                    </div>
                    <a href="{{ route('paths.index') }}" class="btn btn--ghost">Semua jalur →</a>
                </div>
                <div class="grid grid-3">
                    @each('partials.path-card', $paths, 'path')
                </div>
            </div>
        </section>
    @endif

    {{-- PRODUK UNGGULAN --}}
    @if ($featured)
        <section class="section">
            <div class="wrap">
                <div class="feature-banner">
                    <div>
                        <span class="eyebrow" style="color:var(--sun)">{{ $featured->badge ?: 'Paling dicari' }}</span>
                        <h2>{{ $featured->name }}</h2>
                        @if ($featured->tagline)<p>{{ $featured->tagline }}</p>@endif
                        @if ($featured->features)
                            <ul class="checks" style="margin:18px 0 22px">
                                @foreach (array_slice($featured->features, 0, 5) as $feature)<li>{{ $feature }}</li>@endforeach
                            </ul>
                        @endif
                        <div class="price" style="margin-bottom:18px"><b>{{ $featured->price_label }}</b>@if ($featured->compare_price_label)<s>{{ $featured->compare_price_label }}</s>@endif</div>
                        <div class="hero-actions" style="margin:0">
                            <a href="{{ route('products.buy', $featured) }}" class="btn btn--sun" target="_blank" rel="noopener">Ambil di lynk.id ↗</a>
                            <a href="{{ route('products.show', $featured) }}" class="btn btn--ghost" style="border-color:#fff;color:#fff">Lihat isinya</a>
                        </div>
                    </div>
                    <div class="feature-banner-art">
                        @if ($featured->image_url)<img src="{{ $featured->image_url }}" alt="">@else<span aria-hidden="true">🎒</span>@endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- LAPAK --}}
    @if ($products->isNotEmpty())
        <section class="section {{ $featured ? 'section--soft' : '' }}">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Lapak</span>
                        <h2>Starter kit supaya lamaranmu dilirik.</h2>
                        <p>Disusun khusus untuk melamar kerja remote. Pembayaran aman lewat lynk.id.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn--ghost">Semua produk →</a>
                </div>
                <div class="grid grid-3">
                    @each('partials.product-card', $products, 'product')
                </div>
            </div>
        </section>
    @endif

    {{-- ARTIKEL --}}
    @if ($posts->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Belajar</span>
                        <h2>Bacaan terbaru</h2>
                    </div>
                    <a href="{{ route('posts.index') }}" class="btn btn--ghost">Semua artikel →</a>
                </div>
                <div class="grid grid-3">
                    @each('partials.post-card', $posts, 'post')
                </div>
            </div>
        </section>
    @endif

    {{-- CEK LOKER PALSU --}}
    <section class="section section--soft">
        <div class="wrap">
            <div class="note note--bad" style="display:flex;gap:18px;align-items:center;flex-wrap:wrap;justify-content:space-between;padding:24px">
                <div>
                    <b style="font-size:1.2rem">🛡️ Ragu sama loker "kerja dari rumah" yang kamu temukan?</b>
                    Jawab 10 pertanyaan singkat dan lihat seberapa besar risikonya penipuan.
                </div>
                <a href="{{ route('scam-check') }}" class="btn btn--ghost">Cek sekarang →</a>
            </div>
        </div>
    </section>

    {{-- FAQ + GABUNG --}}
    <section class="section">
        <div class="wrap" style="display:grid;gap:56px">
            <div>
                <div class="section-head"><div><span class="eyebrow">Pertanyaan umum</span><h2>Sebelum kamu mulai</h2></div></div>
                <div class="faq">
                    <details><summary>Apakah harus jago bahasa Inggris?</summary><p>Tidak selalu. Banyak loker remote dari perusahaan Indonesia yang tidak mewajibkan bahasa Inggris. Gunakan filter "Tanpa wajib Inggris" di halaman loker. Untuk perusahaan luar negeri, kemampuan membaca dan menulis dasar biasanya sudah cukup untuk posisi pemula.</p></details>
                    <details><summary>Saya belum punya pengalaman. Bisa kerja remote?</summary><p>Bisa. Mulailah dari posisi ramah pemula seperti customer support, virtual assistant, atau moderator konten. Ikuti jalur belajarnya, siapkan portofolio kecil, lalu lamar loker berlabel "Ramah pemula".</p></details>
                    <details><summary>Bagaimana kalian memastikan lokernya asli?</summary><p>Setiap loker dicek ke situs karier resmi atau halaman perusahaan di platform tepercaya. Loker yang meminta biaya pendaftaran, deposit, atau tugas "like dan subscribe berbayar" tidak kami tampilkan.</p></details>
                    <details><summary>Bagaimana cara membeli produk di lapak?</summary><p>Klik tombol "Ambil di lynk.id". Kamu akan diarahkan ke halaman produk di lynk.id, bayar lewat QRIS, e-wallet, atau transfer bank, lalu file langsung dikirim ke email kamu.</p></details>
                    <details><summary>Apakah semua konten di sini berbayar?</summary><p>Tidak. Loker, jalur belajar, artikel, dan alat cek loker palsu semuanya gratis. Produk di lapak adalah bahan siap pakai untuk kamu yang ingin lebih cepat.</p></details>
                </div>
            </div>
            @include('partials.join')
        </div>
    </section>
@endsection
