<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningPath;
use App\Models\RoadmapStep;
use App\Support\Points;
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
        $step->load('activities');

        return view('admin.roadmap.form', [
            'step' => $step,
            'paths' => LearningPath::orderBy('sort_order')->orderBy('id')->get(),
            'general' => Points::format($step->activities->whereNull('learning_path_id')),
            'perPath' => $step->activities->whereNotNull('learning_path_id')->groupBy('learning_path_id')->map(fn ($a) => Points::format($a)),
        ]);
    }

    public function update(Request $request, RoadmapStep $step)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:150'],
            'goal' => ['required', 'string', 'max:600'],
            'description' => ['nullable', 'string', 'max:2000'],
            'output' => ['required', 'string', 'max:120'],
            'materials' => ['nullable', 'string'],
            'general' => ['nullable', 'string'],
            'path' => ['nullable', 'array'],
            'path.*' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($step, $data, $request) {
            $step->update($request->only(['label', 'title', 'goal', 'description', 'output', 'materials']) + ['is_published' => $request->boolean('is_published')]);

            $step->activities()->delete();
            $this->createPoints($step, $data['general'] ?? '', null);
            foreach ($data['path'] ?? [] as $pathId => $text) {
                if (LearningPath::whereKey($pathId)->exists()) {
                    $this->createPoints($step, (string) $text, (int) $pathId);
                }
            }
        });

        return redirect()->route('admin.roadmap.edit', $step)->with('status', "Step {$step->code} disimpan.");
    }

    private function createPoints(RoadmapStep $step, string $text, ?int $pathId): void
    {
        foreach (Points::parse($text) as $i => $point) {
            // Poin khusus profesi selalu tampil setelah poin umum.
            $step->activities()->create([
                'text' => $point['title'],
                'body' => $point['body'] ?: null,
                'learning_path_id' => $pathId,
                'sort_order' => ($pathId ? 100 : 0) + $i,
            ]);
        }
    }
}
