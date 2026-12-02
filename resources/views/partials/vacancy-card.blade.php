<a href="{{ route('vacancies.show', $vacancy) }}" class="card job">
    <div class="job-top">
        <div class="job-logo" aria-hidden="true">{{ mb_strtoupper(mb_substr($vacancy->company, 0, 1)) }}</div>
        <div>
            <p class="job-title">{{ $vacancy->title }}</p>
            <div class="job-company">{{ $vacancy->company }}</div>
        </div>
    </div>
    <div class="chips">
        <span class="chip chip--brand">{{ $vacancy->category_label }}</span>
        <span class="chip">{{ $vacancy->job_type_label }}</span>
        @if ($vacancy->level === 'pemula')<span class="chip chip--sun">🌱 Ramah pemula</span>@endif
        <span class="chip">{{ $vacancy->scope === 'global' ? '🌏 Luar negeri' : '🇮🇩 Indonesia' }}</span>
        @unless ($vacancy->english_required)<span class="chip">Tanpa wajib Inggris</span>@endunless
    </div>
    <div class="job-meta">
        <span class="job-salary">{{ $vacancy->salary_text ?: 'Gaji tidak disebutkan' }}</span>
        @if ($vacancy->is_verified)
            <span class="verified">✓ Sudah dicek</span>
        @else
            <span>{{ $vacancy->published_at?->diffForHumans() }}</span>
        @endif
    </div>
</a>
