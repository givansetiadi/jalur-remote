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

        return view('site.paths.show', [
            'path' => $learningPath->load('product'),
            'others' => LearningPath::published()->whereKeyNot($learningPath->id)->take(3)->get(),
            'vacancies' => Vacancy::open()->where('level', 'pemula')->latest('published_at')->take(3)->get(),
        ]);
    }
}
