<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\Vacancy;

class PathController extends Controller
{
    public function index()
    {
        return view('site.paths.index', ['paths' => LearningPath::published()->get()]);
    }

    public function show(LearningPath $learningPath)
    {
        abort_unless($learningPath->is_published, 404);

        // Posisi di daftar menentukan warnanya, sama seperti kartu di halaman profesi.
        $order = LearningPath::published()->pluck('id');
        $others = LearningPath::published()->whereKeyNot($learningPath->id)->take(3)->get()
            ->each(fn ($p) => $p->color_vars = LearningPath::colorVars((int) $order->search($p->id)));

        return view('site.paths.show', [
            'path' => $learningPath->load('product'),
            'colorVars' => LearningPath::colorVars((int) $order->search($learningPath->id)),
            'others' => $others,
            'vacancies' => Vacancy::open()->where('level', 'pemula')->latest('published_at')->take(3)->get(),
        ]);
    }
}
