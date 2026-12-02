<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Markdown;
use App\Support\Options;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningPath extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'icon', 'summary', 'difficulty', 'duration_text', 'salary_text', 'steps',
        'product_id', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getDifficultyLabelAttribute(): string
    {
        return Options::label(Options::DIFFICULTIES, $this->difficulty);
    }

    /**
     * Langkah ditulis di admin sebagai Markdown; setiap "## Judul" memulai satu langkah.
     *
     * @return array<int, array{title: string, html: string}>
     */
    public function getStepListAttribute(): array
    {
        $parts = preg_split('/^##\s+/m', str_replace("\r\n", "\n", (string) $this->steps));
        $steps = [];

        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            [$title, $body] = array_pad(explode("\n", $part, 2), 2, '');
            $steps[] = ['title' => trim($title), 'html' => Markdown::render(trim($body))];
        }

        return $steps;
    }
}
