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
    /** Warna kartu bergiliran sesuai urutan tampil, memakai warna jalur roadmap: [warna, warna muda]. */
    public const PALETTE = [
        ['#e0562c', '#fdeae3'], ['#c98a00', '#fdf3dc'], ['#2e9e5b', '#e3f4ea'], ['#138a8a', '#ddf1f1'],
        ['#3a4bc0', '#e6e9fa'], ['#7a4bb5', '#efe8f8'], ['#d23b6e', '#fbe5ed'],
    ];

    public static function colorVars(int $index): string
    {
        [$c, $t] = self::PALETTE[$index % count(self::PALETTE)];

        return "--c:{$c};--t:{$t}";
    }

    /** @return array<int, string> Penghasilan dipecah per baris (lokal / luar). */
    public function getSalaryLinesAttribute(): array
    {
        $text = \Illuminate\Support\Str::after((string) $this->salary_text, 'Perkiraan ');

        return array_values(array_filter(array_map('trim', explode('·', $text)))) ?: ['–'];
    }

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
