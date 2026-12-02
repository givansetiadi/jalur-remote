<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningPath;
use App\Models\Product;
use App\Support\Options;
use Illuminate\Http\Request;

class PathController extends Controller
{
    public function index()
    {
        return view('admin.paths.index', ['paths' => LearningPath::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.paths.form', [
            'path' => new LearningPath(['is_published' => true, 'icon' => 'compass', 'difficulty' => 'pemula', 'steps' => "## Langkah pertama\nTulis penjelasan di sini.\n\n## Langkah kedua\n..."]),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $path = LearningPath::create($this->validated($request));

        return redirect()->route('admin.paths.edit', $path)->with('status', 'Jalur belajar disimpan.');
    }

    public function edit(LearningPath $path)
    {
        return view('admin.paths.form', ['path' => $path, 'products' => Product::orderBy('name')->get()]);
    }

    public function update(Request $request, LearningPath $path)
    {
        $path->update($this->validated($request));

        return redirect()->route('admin.paths.edit', $path)->with('status', 'Jalur belajar diperbarui.');
    }

    public function destroy(LearningPath $path)
    {
        $path->delete();

        return redirect()->route('admin.paths.index')->with('status', 'Jalur belajar dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'icon' => ['required', 'string', 'max:16'],
            'summary' => ['required', 'string', 'max:300'],
            'difficulty' => ['required', 'in:'.implode(',', array_keys(Options::DIFFICULTIES))],
            'duration_text' => ['nullable', 'string', 'max:80'],
            'salary_text' => ['nullable', 'string', 'max:120'],
            'steps' => ['required', 'string'],
            'product_id' => ['nullable', 'exists:products,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
