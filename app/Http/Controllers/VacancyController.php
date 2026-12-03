<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vacancy;
use App\Support\JobSources;

class VacancyController extends Controller
{
    /** Halaman /loker: kartu sumber cari kerja (portal, papan loker remote, freelance). */
    public function index()
    {
        return view('site.vacancies.index', ['groups' => JobSources::GROUPS]);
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
