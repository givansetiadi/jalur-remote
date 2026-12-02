<?php

namespace App\Models;

use App\Support\Markdown;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoadmapStep extends Model
{
    protected $fillable = ['number', 'label', 'title', 'goal', 'description', 'materials', 'output', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(RoadmapActivity::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Produk lapak yang ditempel di step ini. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'roadmap_step', 'number')->where('is_published', true)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('number');
    }

    public function getCodeAttribute(): string
    {
        return str_pad((string) $this->number, 2, '0', STR_PAD_LEFT);
    }

    public function getMaterialsHtmlAttribute(): string
    {
        return Markdown::render($this->materials);
    }
}
