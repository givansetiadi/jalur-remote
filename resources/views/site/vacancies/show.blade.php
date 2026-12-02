@extends('layouts.site')

@section('title', $vacancy->title.' di '.$vacancy->company)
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
    <section class="page-head">
        <div class="wrap">
            <p class="crumbs"><a href="{{ route('vacancies.index') }}">Loker</a> / <a href="{{ route('vacancies.index', ['kategori' => $vacancy->category]) }}">{{ $vacancy->category_label }}</a></p>
            <p style="margin:0 0 4px;color:var(--ink-2)">
                @if ($vacancy->company_url)<a href="{{ $vacancy->company_url }}" target="_blank" rel="noopener nofollow">{{ $vacancy->company }} ↗</a>@else{{ $vacancy->company }}@endif
            </p>
            <h1>{{ $vacancy->title }}</h1>
            <p class="meta" style="margin:0">
                <span>{{ $vacancy->category_label }}</span><span>{{ $vacancy->job_type_label }}</span><span>{{ $vacancy->level_label }}</span><span>{{ $vacancy->scope_label }}</span>
            </p>
        </div>
    </section>

    <div class="wrap">
        <div class="detail detail--job">
            <article>
                @if ($vacancy->is_closed)
                    <div class="note note--warn" style="margin-bottom:20px"><b>Loker ini sudah ditutup.</b>Lihat loker serupa di bawah.</div>
                @endif
                <div class="prose">
                    {!! $vacancy->description_html !!}
                    @if ($vacancy->requirements)
                        <h2>Kualifikasi</h2>
                        {!! $vacancy->requirements_html !!}
                    @endif
                </div>

                <div class="note note--bad" style="margin-top:28px;max-width:680px">
                    <b>Jangan membayar apa pun.</b>Biaya pendaftaran, pelatihan, atau seragam adalah tanda penipuan. <a href="{{ route('scam-check') }}">Cek loker palsu</a>
                </div>

                @if ($related->isNotEmpty())
                    <h2 style="margin:48px 0 12px">Loker serupa</h2>
                    <div class="jobs">@each('partials.vacancy-card', $related, 'vacancy')</div>
                @endif
            </article>

            <aside class="side">
                @if ($vacancy->is_verified)
                    <div><span class="stamp stamp--lg"><b>Dicek</b>{{ ($vacancy->verified_at ?? $vacancy->updated_at)->format('d.m.Y') }}</span></div>
                @endif
                <div class="facts">
                    <div><span>Gaji</span><b>{{ $vacancy->salary_text ?: 'Tidak disebut' }}</b></div>
                    <div><span>Tipe</span><b>{{ $vacancy->job_type_label }}</b></div>
                    <div><span>Bahasa Inggris</span><b>{{ $vacancy->english_required ? 'Wajib' : 'Tidak wajib' }}</b></div>
                    <div><span>Diposting</span><b>{{ $vacancy->published_at?->translatedFormat('j M Y') }}</b></div>
                    @if ($vacancy->deadline)<div><span>Batas lamar</span><b>{{ $vacancy->deadline->translatedFormat('j M Y') }}</b></div>@endif
                    @if ($vacancy->source)<div><span>Sumber</span><b>{{ $vacancy->source }}</b></div>@endif
                </div>
                @unless ($vacancy->is_closed)
                    <a href="{{ route('vacancies.apply', $vacancy) }}" class="btn btn--blue btn--block" target="_blank" rel="noopener nofollow">Lamar di situs resmi ↗</a>
                @endunless
                @if ($vacancy->is_verified)
                    <p class="muted" style="font-size:.86rem;margin:0">{{ $vacancy->verified_note ?: 'Link lamaran sudah dicocokkan dengan sumber resmi perusahaan.' }}</p>
                @else
                    <div class="note note--warn"><b>Belum dicek</b>Pastikan sendiri link lamarannya mengarah ke situs resmi perusahaan.</div>
                @endif
                <p style="font-size:.88rem;margin:0">Belum siap melamar? <a href="{{ route('home') }}#step-5">Step 05: persiapan melamar</a></p>
            </aside>
        </div>
    </div>
@endsection
