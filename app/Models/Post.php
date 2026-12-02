<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Markdown;
use App\Support\Options;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'category', 'excerpt', 'body', 'cover_image', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function getCategoryLabelAttribute(): string
    {
        return Options::label(Options::POST_CATEGORIES, $this->category);
    }

    /** Warna kategori untuk label dan kartu: --c (warna), --t (warna muda). */
    public function getCategoryVarsAttribute(): string
    {
        [$c, $t] = match ($this->category) {
            'cv' => ['#138a8a', '#ddf1f1'],
            'interview' => ['#7a4bb5', '#efe8f8'],
            'freelance' => ['#e0562c', '#fdeae3'],
            'skill' => ['#2e9e5b', '#e3f4ea'],
            'keamanan' => ['#c0392b', '#fbe4e1'],
            'cerita' => ['#d23b6e', '#fbe5ed'],
            default => ['#3a4bc0', '#e6e9fa'],
        };

        return "--c:{$c};--t:{$t}";
    }

    public function getBodyHtmlAttribute(): string
    {
        return Markdown::render($this->body);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null;
    }

    public function getReadingMinutesAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }
}
