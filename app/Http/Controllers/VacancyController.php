<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vacancy;
use App\Support\Options;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index()
    {
        // Paket data loker dari lapak: produk yang punya tanggal data, terbaru dulu.
        $dataPacks = Product::published()->whereNotNull('data_date')
            ->reorder()->orderByDesc('data_date')->orderBy('sort_order')->take(8)->get();

        return view('site.vacancies.index', compact('dataPacks'));
    }

    public function show(Vacancy $vacancy)
    {
        abort_unless($vacancy->is_published, 404);

        return view('site.vacancies.show', [
            'vacancy' => $vacancy,
            'related' => Vacancy::open()->where('category', $vacancy->category)->whereKeyNot($vacancy->id)->latest('published_at')->take(3)->get(),
            'product' => Product::published()->where('is_featured', true)->first(),
        ]);
    }

    /** Catat klik lalu teruskan ke link lamaran resmi. */
    public function apply(Vacancy $vacancy)
    {
        abort_unless($vacancy->is_published, 404);
        $vacancy->increment('clicks');

        return redirect()->away($vacancy->apply_url);
    }
}
