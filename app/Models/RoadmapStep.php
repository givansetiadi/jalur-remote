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

    /**
     * Warna jalur per step (gaya peta KRL/MRT):
     * [warna utama, warna muda, teks di atas warna utama, warna untuk teks di latar terang].
     */
    public const COLORS = [
        1 => ['#e0562c', '#fcebe4', '#ffffff', '#c2421b'],
        2 => ['#e9a21a', '#fdf3dc', '#1c1c1c', '#9a6300'],
        3 => ['#2e9e5b', '#e3f4ea', '#ffffff', '#1f7a43'],
        4 => ['#138a8a', '#dff2f1', '#ffffff', '#0e6e6e'],
        5 => ['#2a3aa3', '#e7e9f8', '#ffffff', '#2a3aa3'],
        6 => ['#7a4bb5', '#efe8f8', '#ffffff', '#6a3ca3'],
        7 => ['#d23b6e', '#fbe6ee', '#ffffff', '#b22a58'],
    ];

    public function getColorsAttribute(): array
    {
        return self::COLORS[(($this->number - 1) % 7) + 1];
    }

    /** Variabel CSS untuk elemen step: --c (utama), --t (muda), --on (teks di atas warna utama). */
    public function getStyleVarsAttribute(): string
    {
        [$c, $t, $on, $ct] = $this->colors;

        return "--c:{$c};--t:{$t};--on:{$on};--ct:{$ct}";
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
