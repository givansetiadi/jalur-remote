<a href="{{ route('vacancies.show', $vacancy) }}" class="card job">
    <div class="job-top">
        <div class="monogram" aria-hidden="true">{{ mb_strtoupper(mb_substr($vacancy->company, 0, 1)) }}</div>
        <div>
            <p class="job-title">{{ $vacancy->title }}</p>
            <div class="job-company">{{ $vacancy->company }}</div>
        </div>
    </div>
    <div class="tags">
        <span class="tag tag--emerald">{{ $vacancy->category_label }}</span>
        <span class="tag">{{ $vacancy->job_type_label }}</span>
        @if ($vacancy->level === 'pemula')<span class="tag tag--gold">Ramah pemula</span>@endif
        <span class="tag tag--line">@icon($vacancy->scope === 'global' ? 'globe' : 'map-pin') {{ $vacancy->scope === 'global' ? 'Luar negeri' : 'Indonesia' }}</span>
        @unless ($vacancy->english_required)<span class="tag tag--line">Tanpa wajib Inggris</span>@endunless
    </div>
    <div class="job-foot">
        <span class="job-salary">{{ $vacancy->salary_text ?: 'Gaji tidak disebutkan' }}</span>
        @if ($vacancy->is_verified)
            <span class="verified">@icon('shield') Terverifikasi</span>
        @else
            <span>{{ $vacancy->published_at?->diffForHumans() }}</span>
        @endif
    </div>
</a>
