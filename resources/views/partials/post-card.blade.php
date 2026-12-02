@php
    $icons = ['panduan' => 'compass', 'cv' => 'file', 'interview' => 'users', 'freelance' => 'briefcase', 'skill' => 'sparkle', 'keamanan' => 'shield', 'cerita' => 'quote'];
@endphp
<a href="{{ route('posts.show', $post) }}" class="card post-card">
    <div class="post-cover">
        @if ($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="" loading="lazy">
        @else
            <div class="cover-art">@icon($icons[$post->category] ?? 'book')<span>{{ $post->category_label }}</span></div>
        @endif
    </div>
    <div class="post-body">
        <span class="kicker">{{ $post->category_label }}</span>
        <h3>{{ $post->title }}</h3>
        @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
        <div class="post-meta">{{ $post->published_at?->translatedFormat('j F Y') }} · {{ $post->reading_minutes }} menit baca</div>
    </div>
</a>
