<a href="{{ route('posts.show', $post) }}" class="post-card" style="{{ $post->category_vars }}">
    @if ($post->cover_url)<img src="{{ $post->cover_url }}" alt="" class="post-card-img" loading="lazy">@endif
    <span class="cat-chip">{{ $post->category_label }}</span>
    <h3>{{ $post->title }}</h3>
    @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
    <span class="post-card-meta">{{ $post->published_at?->translatedFormat('j M Y') }}<span aria-hidden="true">·</span>{{ $post->reading_minutes }} menit baca</span>
</a>
