<a href="{{ route('posts.show', $post) }}" class="post-row">
    <span class="cat">{{ $post->category_label }}</span>
    <span>
        <b>{{ $post->title }}</b>
        @if ($post->excerpt)<span class="ex">{{ $post->excerpt }}</span>@endif
    </span>
    <span class="date">{{ $post->published_at?->translatedFormat('j M Y') }}</span>
</a>
