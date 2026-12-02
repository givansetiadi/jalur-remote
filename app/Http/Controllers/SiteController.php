<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\Post;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\Testimonial;
use App\Models\Vacancy;
use App\Support\Options;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'vacancies' => Vacancy::open()->latest('published_at')->latest('id')->take(6)->get(),
            'openCount' => Vacancy::open()->count(),
            'paths' => LearningPath::published()->take(6)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'products' => Product::published()->take(3)->get(),
            'featured' => Product::published()->where('is_featured', true)->first(),
            'testimonials' => Testimonial::published()->take(6)->get(),
            'verifiedCount' => Vacancy::open()->where('is_verified', true)->count(),
        ]);
    }

    public function scamCheck()
    {
        return view('site.scam-check', [
            'posts' => Post::published()->where('category', 'keamanan')->latest('published_at')->take(3)->get(),
        ]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:190'],
            'name' => ['nullable', 'string', 'max:80'],
            'interest' => ['nullable', 'in:'.implode(',', array_keys(Options::INTERESTS))],
        ]);

        $data['email'] = strtolower($data['email']);
        Subscriber::updateOrCreate(['email' => $data['email']], array_filter($data));

        return back()->with('subscribed', true)->withFragment('gabung');
    }

    public function sitemap()
    {
        $urls = collect([route('home'), route('vacancies.index'), route('posts.index'), route('paths.index'), route('products.index'), route('scam-check')])
            ->merge(Vacancy::open()->pluck('slug')->map(fn ($s) => route('vacancies.show', $s)))
            ->merge(Post::published()->pluck('slug')->map(fn ($s) => route('posts.show', $s)))
            ->merge(LearningPath::published()->pluck('slug')->map(fn ($s) => route('paths.show', $s)))
            ->merge(Product::published()->pluck('slug')->map(fn ($s) => route('products.show', $s)));

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
