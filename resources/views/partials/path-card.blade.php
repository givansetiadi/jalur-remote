<a href="{{ route('paths.show', $path) }}" class="card path-card">
    <div class="path-icon">{!! \App\Support\Icon::path($path->icon) !!}</div>
    <h3>{{ $path->title }}</h3>
    <p>{{ $path->summary }}</p>
    <div class="path-facts">
        <div><span>Level</span><b>{{ $path->difficulty_label }}</b></div>
        <div><span>Durasi</span><b>{{ $path->duration_text ?: '–' }}</b></div>
    </div>
</a>
