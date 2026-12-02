<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoadmapActivity extends Model
{
    public $timestamps = false;

    protected $fillable = ['roadmap_step_id', 'learning_path_id', 'text', 'sort_order'];

    public function step(): BelongsTo
    {
        return $this->belongsTo(RoadmapStep::class, 'roadmap_step_id');
    }

    public function path(): BelongsTo
    {
        return $this->belongsTo(LearningPath::class, 'learning_path_id');
    }

    /**
     * Kunci progres di browser pengunjung. Berbasis teks (bukan id) supaya progres tetap ada
     * walau admin menyimpan ulang daftar aktivitas; hanya teks yang diubah yang progresnya mulai ulang.
     */
    public function getKeyCodeAttribute(): string
    {
        return substr(md5($this->roadmap_step_id.'|'.$this->learning_path_id.'|'.trim($this->text)), 0, 12);
    }
}
