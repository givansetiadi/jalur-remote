@extends('layouts.site')

@section('content')
    {{-- ============ HERO ============ --}}
    <section class="hero">
        <div class="wrap">
            <div>
                <span class="eyebrow reveal">{{ $site['tagline'] }}</span>
                <h1 class="reveal reveal-2">{!! preg_replace('/(dari mana saja)/iu', '<em>$1</em>', e($site['hero_title'])) !!}</h1>
                <p class="lead reveal reveal-2">{{ $site['hero_subtitle'] }}</p>
                <div class="hero-actions reveal reveal-3">
                    <a href="{{ route('paths.index') }}" class="btn btn--gold">Mulai perjalananmu @icon('arrow-right')</a>
                    <a href="{{ route('vacancies.index') }}" class="btn btn--line">Lihat loker remote</a>
                </div>
                <div class="hero-stats reveal reveal-3">
                    <div><b>{{ $openCount }}</b>loker remote terbuka</div>
                    <div><b>{{ $verifiedCount }}</b>sudah diverifikasi</div>
                    <div><b>{{ $paths->count() }}</b>jalur profesi</div>
                </div>
            </div>

            <div class="pass reveal reveal-3" aria-label="Rute menuju kerja remote">
                <div class="pass-top"><span>Boarding pass</span><span>Kelas · Remote</span></div>
                <div class="pass-route">
                    <div class="pass-code">Kantor<small>Berangkat</small></div>
                    <div class="pass-line">@icon('plane')</div>
                    <div class="pass-code pass-code--end">Bebas<small>Tujuan</small></div>
                </div>
                <div class="pass-meta">
                    <div><span>Penumpang</span><b>Kamu</b></div>
                    <div><span>Rute</span><b>4 pemberhentian</b></div>
                    <div><span>Biaya mulai</span><b>Rp0</b></div>
                </div>
                <div class="pass-tear"></div>
                <ol class="pass-stops">
                    <li><i>1</i><div><b>Pilih profesi remote</b><small>Sesuaikan dengan minat dan kemampuanmu</small></div></li>
                    <li><i>2</i><div><b>Kuasai skill intinya</b><small>Jalur belajar terarah, sumbernya gratis</small></div></li>
                    <li><i>3</i><div><b>Siapkan lamaran yang dilirik</b><small>CV ramah ATS, cover letter, portofolio</small></div></li>
                    <li><i>★</i><div><b>Lamar loker yang terverifikasi</b><small>Bebas modus penipuan</small></div></li>
                </ol>
                <div class="pass-barcode" aria-hidden="true"></div>
            </div>
        </div>
    </section>

    {{-- ============ JAMINAN ============ --}}
    <div class="assure">
        <div class="wrap">
            <div>@icon('shield')<span>Diverifikasi manual<small>Dicek ke sumber resmi</small></span></div>
            <div>@icon('clock')<span>Selalu terkini<small>Loker tutup otomatis hilang</small></span></div>
            <div>@icon('lock')<span>Tanpa biaya pelamar<small>Loker berbayar kami tolak</small></span></div>
            <div>@icon('card')<span>Pembayaran aman<small>Diproses oleh lynk.id</small></span></div>
        </div>
    </div>

    {{-- ============ MASALAH → SOLUSI ============ --}}
    <section class="section">
        <div class="wrap">
            <div class="head">
                <div>
                    <span class="eyebrow">Kenapa banyak yang menyerah</span>
                    <h2>Masalahnya bukan kemampuanmu. <em>Masalahnya arah.</em></h2>
                    <p>Hampir semua pencari kerja remote tersandung di tiga titik yang sama. Kami merancang semuanya untuk menyelesaikan tiga titik itu.</p>
                </div>
            </div>
            <div class="problems">
                <div class="problem">
                    <div class="problem-num">01</div>
                    <h3>Loker palsu di mana-mana</h3>
                    <p>Iklan "kerja dari rumah" penuh modus: biaya pendaftaran, tugas like berbayar, hingga permintaan OTP.</p>
                    <div class="problem-fix">@icon('check') Setiap loker kami cocokkan dengan sumber resmi sebelum tayang.</div>
                </div>
                <div class="problem">
                    <div class="problem-num">02</div>
                    <h3>CV tidak pernah dibalas</h3>
                    <p>Perusahaan remote memakai sistem penyaring otomatis (ATS). CV yang tidak terbaca tersingkir sebelum dilihat manusia.</p>
                    <div class="problem-fix">@icon('check') Panduan dan template CV yang disusun agar terbaca ATS.</div>
                </div>
                <div class="problem">
                    <div class="problem-num">03</div>
                    <h3>Tidak tahu harus mulai dari mana</h3>
                    <p>Terlalu banyak kursus, terlalu banyak saran. Akhirnya belajar sedikit-sedikit tanpa pernah siap melamar.</p>
                    <div class="problem-fix">@icon('check') Jalur belajar per profesi, langkah demi langkah sampai siap melamar.</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ METODE VERIFIKASI ============ --}}
    <section class="section section--ivory">
        <div class="wrap method">
            <div>
                <span class="eyebrow">Standar verifikasi</span>
                <h2>Empat lapis pengecekan <em>sebelum sebuah loker tayang.</em></h2>
                <p class="lead">Kepercayaanmu adalah hal yang paling kami jaga. Itu sebabnya kami lebih memilih menayangkan sedikit loker yang pasti, daripada banyak loker yang meragukan.</p>
                <div class="seal">
                    <div class="seal-badge">@icon('shield')</div>
                    <div><b>Label "Terverifikasi"</b><span>hanya diberikan setelah keempat langkah ini lolos.</span></div>
                </div>
            </div>
            <div class="method-steps">
                <div class="method-step"><div><h3>Cek identitas perusahaan</h3><p>Situs resmi, domain email, dan jejak perusahaan di LinkedIn harus jelas dan saling cocok.</p></div></div>
                <div class="method-step"><div><h3>Cocokkan dengan sumber asli</h3><p>Lowongan harus ada di halaman karier resmi atau platform rekrutmen tepercaya. Link lamar selalu mengarah ke sana.</p></div></div>
                <div class="method-step"><div><h3>Saring pola penipuan</h3><p>Biaya pendaftaran, tugas berbayar, permintaan OTP, atau gaji tak masuk akal berarti langsung kami tolak.</p></div></div>
                <div class="method-step"><div><h3>Turunkan saat ditutup</h3><p>Loker yang melewati batas lamar otomatis hilang dari daftar, supaya waktumu tidak terbuang.</p></div></div>
            </div>
        </div>
    </section>

    {{-- ============ LOKER TERBARU ============ --}}
    <section class="section">
        <div class="wrap">
            <div class="head">
                <div>
                    <span class="eyebrow">Loker pilihan</span>
                    <h2>Peluang remote <em>terbaru.</em></h2>
                    <p>Dikurasi setiap hari, dari perusahaan Indonesia dan luar negeri.</p>
                </div>
                <a href="{{ route('vacancies.index') }}" class="link-arrow">Semua loker @icon('arrow-right')</a>
            </div>
            @if ($vacancies->isEmpty())
                <div class="empty">@icon('search')Loker baru sedang dikurasi. Kembali lagi besok.</div>
            @else
                <div class="grid grid-3">@each('partials.vacancy-card', $vacancies, 'vacancy')</div>
            @endif
        </div>
    </section>

    {{-- ============ RENCANA 30 HARI ============ --}}
    <section class="section on-dark" style="background:radial-gradient(700px 400px at 100% 0%, rgba(220,194,139,.12), transparent 60%), var(--forest)">
        <div class="wrap">
            <div class="head">
                <div>
                    <span class="eyebrow">Rencana 30 hari</span>
                    <h2>Dari bingung sampai <em>siap melamar</em> dalam satu bulan.</h2>
                    <p>Bukan janji instan. Ini rencana kerja yang realistis jika kamu konsisten satu sampai dua jam per hari.</p>
                </div>
            </div>
            <div class="plan">
                <div class="plan-week">
                    <div class="plan-dot">@icon('compass')</div>
                    <div><span class="kicker">Minggu 1</span><h3>Tentukan arah</h3><p>Pilih satu profesi remote dan pahami pekerjaan sehari-harinya.</p><a href="{{ route('paths.index') }}">Pilih jalur @icon('arrow-right')</a></div>
                </div>
                <div class="plan-week">
                    <div class="plan-dot">@icon('book')</div>
                    <div><span class="kicker">Minggu 2</span><h3>Bangun skill inti</h3><p>Ikuti langkah di jalur belajarmu dan kerjakan satu proyek latihan.</p><a href="{{ route('posts.index') }}">Baca panduan @icon('arrow-right')</a></div>
                </div>
                <div class="plan-week">
                    <div class="plan-dot">@icon('file')</div>
                    <div><span class="kicker">Minggu 3</span><h3>Siapkan lamaran</h3><p>Susun CV ramah ATS, cover letter, dan portofolio kecil yang meyakinkan.</p><a href="{{ route('products.index') }}">Lihat starter kit @icon('arrow-right')</a></div>
                </div>
                <div class="plan-week">
                    <div class="plan-dot">@icon('send')</div>
                    <div><span class="kicker">Minggu 4</span><h3>Melamar dengan strategi</h3><p>Kirim lima lamaran berkualitas per minggu ke loker yang terverifikasi.</p><a href="{{ route('vacancies.index', ['level' => 'pemula']) }}">Loker ramah pemula @icon('arrow-right')</a></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ JALUR BELAJAR ============ --}}
    @if ($paths->isNotEmpty())
        <section class="section section--ivory">
            <div class="wrap">
                <div class="head">
                    <div>
                        <span class="eyebrow">Jalur belajar</span>
                        <h2>Pilih profesimu. <em>Kami tunjukkan rutenya.</em></h2>
                        <p>Setiap jalur berisi langkah konkret, perkiraan durasi, kisaran penghasilan, dan sumber belajar gratis.</p>
                    </div>
                    <a href="{{ route('paths.index') }}" class="link-arrow">Semua jalur @icon('arrow-right')</a>
                </div>
                <div class="grid grid-3">@each('partials.path-card', $paths, 'path')</div>
            </div>
        </section>
    @endif

    {{-- ============ TESTIMONI (hanya bila ada yang asli) ============ --}}
    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="head head--center">
                    <div>
                        <span class="eyebrow">Cerita mereka</span>
                        <h2>Mereka sudah <em>sampai di tujuan.</em></h2>
                    </div>
                </div>
                <div class="quotes">
                    @foreach ($testimonials as $t)
                        <figure class="quote">
                            @icon('quote')
                            <blockquote>{{ $t->quote }}</blockquote>
                            <figcaption>
                                @if ($t->photo_url)<img src="{{ $t->photo_url }}" alt="" class="avatar">@else<span class="avatar">{{ $t->initials }}</span>@endif
                                <span><b>{{ $t->name }}</b>{{ $t->outcome }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ PRODUK UNGGULAN ============ --}}
    @if ($featured)
        <section class="section">
            <div class="wrap">
                <div class="showcase">
                    <div>
                        <span class="eyebrow">{{ $featured->badge ?: 'Paling direkomendasikan' }}</span>
                        <h2>{{ $featured->name }}</h2>
                        @if ($featured->tagline)<p class="lead">{{ $featured->tagline }}</p>@endif
                        @if ($featured->features)
                            <ul class="checks" style="margin:26px 0 30px">
                                @foreach (array_slice($featured->features, 0, 5) as $feature)<li>{{ $feature }}</li>@endforeach
                            </ul>
                        @endif
                        <div style="margin-bottom:24px">@include('partials.price', ['product' => $featured])</div>
                        <div style="display:flex;gap:12px;flex-wrap:wrap">
                            <a href="{{ route('products.buy', $featured) }}" class="btn btn--gold" target="_blank" rel="noopener">Dapatkan sekarang @icon('arrow-up-right')</a>
                            <a href="{{ route('products.show', $featured) }}" class="btn btn--line-light">Lihat isi lengkap</a>
                        </div>
                        <div class="showcase-note">
                            <span>@icon('download') Akses instan via email</span>
                            <span>@icon('card') QRIS, e-wallet, transfer</span>
                            <span>@icon('clock') Sekali bayar, pakai selamanya</span>
                        </div>
                    </div>
                    <div class="showcase-art">@include('partials.product-art', ['product' => $featured])</div>
                </div>
            </div>
        </section>
    @endif

    {{-- ============ LAPAK ============ --}}
    @if ($products->isNotEmpty())
        <section class="section {{ $featured ? 'section--tight' : '' }}" style="{{ $featured ? 'padding-top:0' : '' }}">
            <div class="wrap">
                <div class="head">
                    <div>
                        <span class="eyebrow">Starter kit</span>
                        <h2>Bahan lamaran <em>siap pakai.</em></h2>
                        <p>Tidak perlu menyusun dari nol. Tinggal sesuaikan dengan dirimu, lalu kirim.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="link-arrow">Semua produk @icon('arrow-right')</a>
                </div>
                <div class="grid grid-3">@each('partials.product-card', $products, 'product')</div>
            </div>
        </section>
    @endif

    {{-- ============ SURAT PENDIRI (bila diisi) ============ --}}
    @if ($site['founder_note'])
        <section class="section section--ivory">
            <div class="wrap">
                <div class="letter">
                    <span class="eyebrow">Dari pendiri</span>
                    <div class="icon-quote">@icon('quote')</div>
                    <div class="letter-body">
                        @foreach (preg_split('/\R{2,}/', trim($site['founder_note'])) as $para)<p>{{ $para }}</p>@endforeach
                    </div>
                    @if ($site['founder_name'])
                        <div class="letter-sign"><b>{{ $site['founder_name'] }}</b>@if ($site['founder_role'])<span>{{ $site['founder_role'] }}</span>@endif</div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ============ PANDUAN ============ --}}
    @if ($posts->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="head">
                    <div>
                        <span class="eyebrow">Panduan</span>
                        <h2>Bacaan untuk <em>langkah berikutnya.</em></h2>
                    </div>
                    <a href="{{ route('posts.index') }}" class="link-arrow">Semua panduan @icon('arrow-right')</a>
                </div>
                <div class="grid grid-3">@each('partials.post-card', $posts, 'post')</div>
            </div>
        </section>
    @endif

    {{-- ============ CEK LOKER PALSU ============ --}}
    <section class="section section--tight section--ivory">
        <div class="wrap">
            <div style="display:grid;grid-template-columns:auto 1fr auto;gap:24px;align-items:center" class="scam-cta">
                <div class="seal-badge" style="box-shadow:0 0 0 4px var(--ivory),0 0 0 5px var(--gold)">@icon('alert')</div>
                <div>
                    <h3 style="font-family:var(--serif);font-weight:400;font-size:1.8rem;margin:0 0 4px">Ragu dengan loker yang kamu temukan?</h3>
                    <p class="muted" style="margin:0">Jawab 10 pertanyaan dan lihat seberapa besar risikonya penipuan. Gratis, tanpa daftar.</p>
                </div>
                <a href="{{ route('scam-check') }}" class="btn btn--dark">Cek sekarang @icon('arrow-right')</a>
            </div>
        </div>
    </section>

    {{-- ============ FAQ + GABUNG ============ --}}
    <section class="section">
        <div class="wrap" style="display:grid;gap:clamp(64px,9vw,112px)">
            <div class="faq-wrap">
                <div>
                    <span class="eyebrow">Pertanyaan umum</span>
                    <h2>Sebelum kamu <em>memulai.</em></h2>
                    <p class="lead">Masih ada yang mengganjal? Hubungi kami lewat Threads, kami senang membantu.</p>
                </div>
                <div class="faq">
                    <details><summary>Apakah saya harus fasih bahasa Inggris?</summary><p>Tidak selalu. Banyak perusahaan Indonesia membuka posisi remote tanpa syarat bahasa Inggris. Gunakan filter "Tanpa wajib Inggris" di halaman loker. Untuk perusahaan luar negeri, kemampuan membaca dan menulis dasar biasanya cukup untuk posisi pemula.</p></details>
                    <details><summary>Saya belum punya pengalaman. Apakah realistis?</summary><p>Realistis. Mulailah dari posisi ramah pemula seperti customer support, virtual assistant, atau admin media sosial. Ikuti jalur belajarnya, bangun portofolio kecil, lalu lamar loker berlabel "Ramah pemula".</p></details>
                    <details><summary>Bagaimana kalian memastikan sebuah loker asli?</summary><p>Setiap loker melewati empat lapis pengecekan: identitas perusahaan, kecocokan dengan sumber resmi, penyaringan pola penipuan, dan penurunan otomatis saat ditutup. Hanya loker yang lolos semuanya yang mendapat label "Terverifikasi".</p></details>
                    <details><summary>Apakah ada jaminan pasti diterima kerja?</summary><p>Tidak ada pihak jujur yang bisa menjamin itu, dan kami tidak akan berpura-pura. Yang kami berikan adalah arah yang jelas, loker yang aman, dan bahan lamaran yang membuat peluangmu jauh lebih besar.</p></details>
                    <details><summary>Bagaimana cara membeli starter kit?</summary><p>Klik tombol "Dapatkan sekarang". Kamu akan diarahkan ke halaman produk di lynk.id. Setelah membayar lewat QRIS, e-wallet, atau transfer bank, file langsung dikirim ke email kamu.</p></details>
                    <details><summary>Apakah semua konten di sini berbayar?</summary><p>Tidak. Loker, jalur belajar, panduan, dan alat cek loker palsu semuanya gratis. Starter kit adalah pilihan untuk kamu yang ingin bergerak lebih cepat.</p></details>
                </div>
            </div>
            @include('partials.join')
        </div>
    </section>
@endsection

@push('head')
<style>@media (max-width: 760px) { .scam-cta { grid-template-columns: 1fr !important; justify-items: start; } }</style>
@endpush
