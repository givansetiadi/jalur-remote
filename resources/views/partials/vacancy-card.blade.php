<a href="{{ route('vacancies.show', $vacancy) }}" class="job">
    <div>
        <span class="job-co">{{ $vacancy->company }}</span>
        <span class="job-title">{{ $vacancy->title }}</span>
        <span class="job-meta">
            <span>{{ $vacancy->category_label }}</span><span>{{ $vacancy->job_type_label }}</span><span>{{ $vacancy->scope === 'global' ? 'Luar negeri' : 'Indonesia' }}</span>@unless ($vacancy->english_required)<span>Tanpa wajib Inggris</span>@endunless @if ($vacancy->level === 'pemula')<span class="beginner">Ramah pemula</span>@endif
        </span>
    </div>
    <div @class(['job-pay', 'none' => ! $vacancy->salary_text])>{{ $vacancy->salary_text ?: 'Gaji tidak disebut' }}</div>
    <div class="job-side">
        @if ($vacancy->is_verified)
            <span class="stamp" title="Sudah dicek ke sumber resmi"><b>Dicek</b>{{ ($vacancy->verified_at ?? $vacancy->updated_at)->format('d.m.y') }}</span>
        @else
            <span class="job-date">{{ $vacancy->published_at?->translatedFormat('j M') }}</span>
        @endif
    </div>
</a>
