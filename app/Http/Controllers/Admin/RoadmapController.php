<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningPath;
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
        $step->load('activities');

        return view('admin.roadmap.form', [
            'step' => $step,
            'paths' => LearningPath::orderBy('sort_order')->orderBy('id')->get(),
            'general' => $step->activities->whereNull('learning_path_id')->pluck('text')->implode("\n"),
            'perPath' => $step->activities->whereNotNull('learning_path_id')->groupBy('learning_path_id')->map(fn ($a) => $a->pluck('text')->implode("\n")),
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
            $this->createLines($step, $data['general'] ?? '', null);
            foreach ($data['path'] ?? [] as $pathId => $text) {
                if (LearningPath::whereKey($pathId)->exists()) {
                    $this->createLines($step, (string) $text, (int) $pathId);
                }
            }
        });

        return redirect()->route('admin.roadmap.edit', $step)->with('status', "Step {$step->code} disimpan.");
    }

    private function createLines(RoadmapStep $step, string $text, ?int $pathId): void
    {
        $lines = collect(preg_split('/\R/', $text))->map(fn ($l) => trim(ltrim(trim($l), '-•*')))->filter()->unique()->values();

        foreach ($lines as $i => $line) {
            // Aktivitas khusus profesi selalu tampil setelah aktivitas umum.
            $step->activities()->create(['text' => mb_substr($line, 0, 255), 'learning_path_id' => $pathId, 'sort_order' => ($pathId ? 100 : 0) + $i]);
        }
    }
}
