@extends('layouts.site')

@section('title', $vacancy->title.' — '.$vacancy->company)
@section('description', 'Loker remote '.$vacancy->title.' di '.$vacancy->company.'. '.$vacancy->job_type_label.', '.$vacancy->level_label.'.')

@push('head')
    {{-- Data terstruktur supaya bisa tampil di Google Jobs --}}
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'JobPosting',
        'title' => $vacancy->title,
        'description' => $vacancy->description_html.$vacancy->requirements_html,
        'datePosted' => $vacancy->published_at?->toDateString(),
        'validThrough' => $vacancy->deadline?->toDateString(),
        'employmentType' => ['full-time' => 'FULL_TIME', 'part-time' => 'PART_TIME', 'kontrak' => 'CONTRACTOR', 'freelance' => 'CONTRACTOR', 'magang' => 'INTERN'][$vacancy->job_type] ?? 'OTHER',
        'hiringOrganization' => array_filter(['@type' => 'Organization', 'name' => $vacancy->company, 'sameAs' => $vacancy->company_url]),
        'jobLocationType' => 'TELECOMMUTE',
        'applicantLocationRequirements' => ['@type' => 'Country', 'name' => 'Indonesia'],
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <nav class="crumbs"><a href="{{ route('vacancies.index') }}">Loker Remote</a><span>/</span><a href="{{ route('vacancies.index', ['kategori' => $vacancy->category]) }}">{{ $vacancy->category_label }}</a></nav>
            <div class="job-top" style="align-items:center">
                <div class="monogram" style="width:68px;height:68px;font-size:2rem;border-radius:18px" aria-hidden="true">{{ mb_strtoupper(mb_substr($vacancy->company, 0, 1)) }}</div>
                <div>
                    <h1 style="margin:0 0 6px;font-size:clamp(2rem,4.6vw,3.2rem)">{{ $vacancy->title }}</h1>
                    <div style="color:var(--on-dark-2);font-size:1.05rem">
                        @if ($vacancy->company_url)<a href="{{ $vacancy->company_url }}" target="_blank" rel="noopener nofollow" style="color:var(--gold-2)">{{ $vacancy->company }} ↗</a>@else{{ $vacancy->company }}@endif
                    </div>
                </div>
            </div>
            <div class="tags" style="margin-top:24px">
                <span class="tag tag--emerald">{{ $vacancy->category_label }}</span>
                <span class="tag">{{ $vacancy->job_type_label }}</span>
                <span class="tag tag--gold">{{ $vacancy->level_label }}</span>
                <span class="tag">{{ $vacancy->scope_label }}</span>
                @if ($vacancy->is_verified)<span class="tag tag--emerald">@icon('shield') Terverifikasi</span>@endif
            </div>
        </div>
    </section>

    <div class="wrap">
        <div class="detail detail--job">
            <article>
                @if ($vacancy->is_closed)
                    <div class="note note--warn" style="margin-bottom:20px">@icon('clock')<div><b>Loker ini sudah ditutup.</b>Lihat loker serupa di bawah.</div></div>
                @endif
                <div class="card prose" style="padding:clamp(24px,4vw,40px)">
                    <h2 style="margin-top:0">Tentang pekerjaan ini</h2>
                    {!! $vacancy->description_html !!}
                    @if ($vacancy->requirements)
                        <h2>Kualifikasi</h2>
                        {!! $vacancy->requirements_html !!}
                    @endif
                </div>

                <div class="note note--bad" style="margin-top:20px">
                    @icon('alert')
                    <div><b>Tetap waspada</b>Jangan pernah membayar biaya pendaftaran, pelatihan, atau seragam. Jika diminta, hentikan proses dan <a href="{{ route('scam-check') }}">cek di sini</a>.</div>
                </div>

                @if ($related->isNotEmpty())
                    <h2 style="margin:56px 0 24px;font-size:2rem">Loker <em>serupa</em></h2>
                    <div class="grid grid-2">@each('partials.vacancy-card', $related, 'vacancy')</div>
                @endif
            </article>

            <aside class="sticky">
                <div class="card">
                    <div class="facts">
                        <div><span>Gaji</span><b>{{ $vacancy->salary_text ?: 'Tidak disebutkan' }}</b></div>
                        <div><span>Tipe</span><b>{{ $vacancy->job_type_label }}</b></div>
                        <div><span>Bahasa Inggris</span><b>{{ $vacancy->english_required ? 'Wajib' : 'Tidak wajib' }}</b></div>
                        <div><span>Diposting</span><b>{{ $vacancy->published_at?->translatedFormat('j M Y') }}</b></div>
                        @if ($vacancy->deadline)<div><span>Batas lamar</span><b>{{ $vacancy->deadline->translatedFormat('j M Y') }}</b></div>@endif
                        @if ($vacancy->source)<div><span>Sumber</span><b>{{ $vacancy->source }}</b></div>@endif
                    </div>
                    @unless ($vacancy->is_closed)
                        <a href="{{ route('vacancies.apply', $vacancy) }}" class="btn btn--gold btn--block" style="margin-top:18px" target="_blank" rel="noopener nofollow">Lamar di situs resmi @icon('arrow-up-right')</a>
                    @endunless
                </div>

                @if ($vacancy->is_verified)
                    <div class="note note--ok">@icon('shield')<div><b>Terverifikasi</b>{{ $vacancy->verified_note ?: 'Link lamaran sudah dicocokkan dengan sumber resmi perusahaan.' }}</div></div>
                @else
                    <div class="note note--warn">@icon('eye')<div><b>Belum diverifikasi</b>Pastikan sendiri link lamarannya mengarah ke situs resmi perusahaan.</div></div>
                @endif

                @if ($product)
                    <div class="card">
                        <span class="kicker">Agar lamaranmu dilirik</span>
                        <h3 style="margin:10px 0 6px">{{ $product->name }}</h3>
                        @if ($product->tagline)<p class="muted" style="font-size:.9rem">{{ $product->tagline }}</p>@endif
                        <div style="margin-bottom:16px">@include('partials.price')</div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn--dark btn--block">Lihat isinya @icon('arrow-right')</a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
