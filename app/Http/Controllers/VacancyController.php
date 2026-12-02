<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vacancy;
use App\Support\Options;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'kategori' => ['nullable', 'in:'.implode(',', array_keys(Options::JOB_CATEGORIES))],
            'level' => ['nullable', 'in:'.implode(',', array_keys(Options::LEVELS))],
            'asal' => ['nullable', 'in:'.implode(',', array_keys(Options::SCOPES))],
            'tipe' => ['nullable', 'in:'.implode(',', array_keys(Options::JOB_TYPES))],
            'tanpa_inggris' => ['nullable', 'boolean'],
        ]);

        $vacancies = Vacancy::open()
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")->orWhere('company', 'like', "%{$term}%"));
            })
            ->when($filters['kategori'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($filters['level'] ?? null, fn ($q, $v) => $q->where('level', $v))
            ->when($filters['asal'] ?? null, fn ($q, $v) => $q->where('scope', $v))
            ->when($filters['tipe'] ?? null, fn ($q, $v) => $q->where('job_type', $v))
            ->when($filters['tanpa_inggris'] ?? false, fn ($q) => $q->where('english_required', false))
            ->orderByDesc('is_verified')
            ->latest('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        // Paket data loker dari lapak: produk yang punya tanggal data, terbaru dulu.
        $dataPacks = Product::published()->whereNotNull('data_date')
            ->reorder()->orderByDesc('data_date')->orderBy('sort_order')->take(8)->get();

        return view('site.vacancies.index', compact('vacancies', 'filters', 'dataPacks'));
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
