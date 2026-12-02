<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Markdown;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasSlug;

    protected $fillable = [
        'name', 'slug', 'tagline', 'description', 'features', 'price', 'compare_price', 'badge', 'data_date',
        'image', 'lynk_url', 'is_featured', 'is_published', 'sort_order', 'roadmap_step',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'data_date' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->price > 0 ? 'Rp'.number_format($this->price, 0, ',', '.') : 'Gratis';
    }

    public function getComparePriceLabelAttribute(): ?string
    {
        return $this->compare_price && $this->compare_price > $this->price
            ? 'Rp'.number_format($this->compare_price, 0, ',', '.')
            : null;
    }

    public function getDescriptionHtmlAttribute(): string
    {
        return Markdown::render($this->description);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    /** Link tujuan tombol beli: link produk, atau link lapak lynk.id umum dari pengaturan. */
    public function getBuyUrlAttribute(): ?string
    {
        return $this->lynk_url ?: Setting::read('lynk_url');
    }
}
