<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Markdown;
use App\Support\Options;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'company', 'company_url', 'category', 'job_type', 'scope', 'level',
        'salary_text', 'english_required', 'description', 'requirements', 'apply_url', 'source',
        'is_verified', 'verified_note', 'verified_at', 'deadline', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'english_required' => 'boolean',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
            'is_published' => 'boolean',
            'deadline' => 'date',
            'published_at' => 'datetime',
        ];
    }

    /** Tayang dan belum lewat deadline. */
    public function scopeOpen(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()));
    }

    public function getIsClosedAttribute(): bool
    {
        return $this->deadline !== null && $this->deadline->lt(today());
    }

    public function getCategoryLabelAttribute(): string
    {
        return Options::label(Options::JOB_CATEGORIES, $this->category);
    }

    public function getJobTypeLabelAttribute(): string
    {
        return Options::label(Options::JOB_TYPES, $this->job_type);
    }

    public function getScopeLabelAttribute(): string
    {
        return Options::label(Options::SCOPES, $this->scope);
    }

    public function getLevelLabelAttribute(): string
    {
        return Options::label(Options::LEVELS, $this->level);
    }

    public function getDescriptionHtmlAttribute(): string
    {
        return Markdown::render($this->description);
    }

    public function getRequirementsHtmlAttribute(): string
    {
        return Markdown::render($this->requirements);
    }
}
