<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Support\Options;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $vacancies = Vacancy::query()
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('title', 'like', "%{$t}%")->orWhere('company', 'like', "%{$t}%")))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.vacancies.index', compact('vacancies'));
    }

    public function create(Request $request)
    {
        // "Duplikat" mengisi form dari loker lain supaya posting loker mirip lebih cepat.
        $source = $request->filled('dari') ? Vacancy::where('slug', $request->dari)->first() : null;
        $vacancy = $source ? $source->replicate(['slug', 'clicks']) : new Vacancy([
            'is_published' => true, 'scope' => 'indonesia', 'level' => 'pemula', 'job_type' => 'full-time', 'category' => 'customer-support',
        ]);

        return view('admin.vacancies.form', compact('vacancy'));
    }

    public function store(Request $request)
    {
        $vacancy = Vacancy::create($this->validated($request));

        return redirect()->route('admin.vacancies.edit', $vacancy)->with('status', 'Loker disimpan.');
    }

    public function edit(Vacancy $vacancy)
    {
        return view('admin.vacancies.form', compact('vacancy'));
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        $vacancy->update($this->validated($request, $vacancy));

        return redirect()->route('admin.vacancies.edit', $vacancy)->with('status', 'Loker diperbarui.');
    }

    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return redirect()->route('admin.vacancies.index')->with('status', 'Loker dihapus.');
    }

    private function validated(Request $request, ?Vacancy $vacancy = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'company' => ['required', 'string', 'max:150'],
            'company_url' => ['nullable', 'url:http,https', 'max:255'],
            'category' => ['required', 'in:'.implode(',', array_keys(Options::JOB_CATEGORIES))],
            'job_type' => ['required', 'in:'.implode(',', array_keys(Options::JOB_TYPES))],
            'scope' => ['required', 'in:'.implode(',', array_keys(Options::SCOPES))],
            'level' => ['required', 'in:'.implode(',', array_keys(Options::LEVELS))],
            'salary_text' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'apply_url' => ['required', 'url:http,https', 'max:255'],
            'source' => ['nullable', 'string', 'max:120'],
            'verified_note' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'published_at' => ['nullable', 'date'],
        ]);

        foreach (['english_required', 'is_verified', 'is_published'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }
        $data['published_at'] = $data['published_at'] ?? ($vacancy?->published_at ?? now());

        // Tanggal pada cap "Dicek": diisi saat pertama kali ditandai sudah dicek.
        $data['verified_at'] = $data['is_verified'] ? ($vacancy?->verified_at ?? now()) : null;

        return $data;
    }
}
