<?php

namespace App\Models;

use App\Support\Markdown;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu poin penting di sebuah step roadmap: judul (text) + penjelasan (body).
 * learning_path_id terisi bila poin ini khusus untuk satu profesi.
 */
class RoadmapActivity extends Model
{
    public $timestamps = false;

    protected $fillable = ['roadmap_step_id', 'learning_path_id', 'text', 'body', 'sort_order'];

    public function step(): BelongsTo
    {
        return $this->belongsTo(RoadmapStep::class, 'roadmap_step_id');
    }

    public function path(): BelongsTo
    {
        return $this->belongsTo(LearningPath::class, 'learning_path_id');
    }

    public function getBodyHtmlAttribute(): string
    {
        return Markdown::render($this->body);
    }
}
