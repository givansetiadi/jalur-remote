<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoadmapStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoadmapController extends Controller
{
    public function index()
    {
        return view('admin.roadmap.index', [
            'steps' => RoadmapStep::withCount('activities')->orderBy('number')->get(),
        ]);
    }

    public function edit(RoadmapStep $step)
    {
        return view('admin.roadmap.form', [
            'step' => $step,
            'points' => $step->activities()->whereNull('learning_path_id')->pluck('text')->implode("\n"),
        ]);
    }

    public function update(Request $request, RoadmapStep $step)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:150'],
            'goal' => ['required', 'string', 'max:300'],
            'output' => ['required', 'string', 'max:120'],
            'points' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($step, $data, $request) {
            $step->update([
                'label' => $data['label'],
                'title' => $data['title'],
                'goal' => $data['goal'],
                'output' => $data['output'],
                'is_published' => $request->boolean('is_published'),
            ]);

            // Satu poin per baris.
            $step->activities()->delete();
            collect(preg_split('/\R/', (string) ($data['points'] ?? '')))
                ->map(fn ($l) => trim(ltrim(trim($l), '-•*')))
                ->filter()->unique()->values()
                ->each(fn ($text, $i) => $step->activities()->create(['text' => mb_substr($text, 0, 255), 'sort_order' => $i]));
        });

        return redirect()->route('admin.roadmap.edit', $step)->with('status', "Step {$step->code} disimpan.");
    }
}
