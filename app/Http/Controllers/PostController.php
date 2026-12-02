<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Support\Options;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'kategori' => ['nullable', 'in:'.implode(',', array_keys(Options::POST_CATEGORIES))],
        ]);

        $posts = Post::published()
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->when($filters['kategori'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('site.posts.index', compact('posts', 'filters'));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->isPast()), 404);
        $post->increment('views');

        return view('site.posts.show', [
            'post' => $post,
            'related' => Post::published()->where('category', $post->category)->whereKeyNot($post->id)->latest('published_at')->take(3)->get(),
            'product' => Product::published()->where('is_featured', true)->first(),
        ]);
    }
}
