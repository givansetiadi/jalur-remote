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
    <div class="wrap">
        <nav class="breadcrumb"><a href="{{ route('vacancies.index') }}">Loker Remote</a> / {{ $vacancy->category_label }}</nav>
        <div class="page-head" style="padding-top:16px">
            <div class="job-top">
                <div class="job-logo" style="width:60px;height:60px;font-size:1.4rem" aria-hidden="true">{{ mb_strtoupper(mb_substr($vacancy->company, 0, 1)) }}</div>
                <div>
                    <h1 style="font-size:clamp(1.6rem,4vw,2.4rem);margin-bottom:4px">{{ $vacancy->title }}</h1>
                    <div class="job-company" style="font-size:1.05rem">
                        @if ($vacancy->company_url)<a href="{{ $vacancy->company_url }}" target="_blank" rel="noopener nofollow">{{ $vacancy->company }} ↗</a>@else{{ $vacancy->company }}@endif
                    </div>
                </div>
            </div>
            <div class="chips" style="margin-top:16px">
                <span class="chip chip--brand">{{ $vacancy->category_label }}</span>
                <span class="chip">{{ $vacancy->job_type_label }}</span>
                <span class="chip chip--sun">{{ $vacancy->level_label }}</span>
                <span class="chip">{{ $vacancy->scope_label }}</span>
            </div>
        </div>

        <div class="detail detail--job">
            <article>
                @if ($vacancy->is_closed)
                    <div class="note note--warn" style="margin-bottom:20px"><b>Loker ini sudah ditutup.</b> Lihat loker serupa di bawah.</div>
                @endif
                <div class="card prose">
                    <h2 style="margin-top:0">Tentang pekerjaan ini</h2>
                    {!! $vacancy->description_html !!}
                    @if ($vacancy->requirements)
                        <h2>Kualifikasi</h2>
                        {!! $vacancy->requirements_html !!}
                    @endif
                </div>

                <div class="note note--bad" style="margin-top:20px">
                    <b>🛡️ Tetap waspada</b>
                    Jangan pernah membayar biaya pendaftaran, pelatihan, atau seragam. Jika diminta, hentikan proses dan <a href="{{ route('scam-check') }}">cek di sini</a>.
                </div>

                @if ($related->isNotEmpty())
                    <h2 style="margin-top:48px;font-size:1.4rem">Loker serupa</h2>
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
                        <a href="{{ route('vacancies.apply', $vacancy) }}" class="btn btn--primary btn--block" style="margin-top:16px" target="_blank" rel="noopener nofollow">Lamar di situs resmi ↗</a>
                    @endunless
                </div>

                @if ($vacancy->is_verified)
                    <div class="note note--ok"><b>✓ Sudah dicek</b>{{ $vacancy->verified_note ?: 'Link lamaran sudah dicocokkan dengan sumber resmi perusahaan.' }}</div>
                @else
                    <div class="note note--warn"><b>Belum diverifikasi</b>Pastikan sendiri link lamarannya mengarah ke situs resmi perusahaan.</div>
                @endif

                @if ($product)
                    <div class="card">
                        <span class="eyebrow">Biar lamaranmu dilirik</span>
                        <h3>{{ $product->name }}</h3>
                        @if ($product->tagline)<p class="muted" style="font-size:.92rem">{{ $product->tagline }}</p>@endif
                        <div class="price" style="margin-bottom:12px"><b>{{ $product->price_label }}</b>@if ($product->compare_price_label)<s>{{ $product->compare_price_label }}</s>@endif</div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn--sun btn--block">Lihat isinya</a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
