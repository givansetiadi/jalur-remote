<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningPath;
use App\Models\Post;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\Vacancy;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['Loker tayang', Vacancy::open()->count(), route('admin.vacancies.index')],
                ['Artikel terbit', Post::published()->count(), route('admin.posts.index')],
                ['Produk', Product::count(), route('admin.products.index')],
                ['Jalur belajar', LearningPath::count(), route('admin.paths.index')],
                ['Pelanggan email', Subscriber::count(), route('admin.subscribers.index')],
            ],
            'topProducts' => Product::orderByDesc('clicks')->take(5)->get(),
            'topVacancies' => Vacancy::orderByDesc('clicks')->take(5)->get(),
            'topPosts' => Post::orderByDesc('views')->take(5)->get(),
            'expiring' => Vacancy::open()->whereNotNull('deadline')->orderBy('deadline')->take(5)->get(),
        ]);
    }
}
