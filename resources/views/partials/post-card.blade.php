@php($icons = ['panduan' => '🧭', 'cv' => '📄', 'interview' => '🎤', 'freelance' => '💼', 'skill' => '🛠️', 'keamanan' => '🛡️', 'cerita' => '💬'])
<a href="{{ route('posts.show', $post) }}" class="card post-card">
    <div class="post-cover">
        @if ($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="" loading="lazy">
        @else
            <span class="post-cover-fallback" aria-hidden="true">{{ $icons[$post->category] ?? '📝' }}</span>
        @endif
    </div>
    <div class="post-body">
        <div><span class="chip chip--brand">{{ $post->category_label }}</span></div>
        <h3>{{ $post->title }}</h3>
        @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
        <div class="post-foot">{{ $post->published_at?->translatedFormat('j M Y') }} · {{ $post->reading_minutes }} menit baca</div>
    </div>
</a>
