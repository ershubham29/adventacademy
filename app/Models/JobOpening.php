<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobOpening extends Model
{
    use HasTranslations;

    public const TYPES = [
        'full_time' => 'Full-time',
        'part_time' => 'Part-time',
        'visiting' => 'Visiting faculty',
        'internship' => 'Internship',
    ];

    protected $fillable = ['title', 'employment_type', 'location', 'experience', 'description', 'show_until', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['show_until' => 'date', 'is_active' => 'boolean'];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('show_until')->orWhere('show_until', '>=', today()->toDateString()))
            ->orderBy('sort_order');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function typeLabel(): string
    {
        return __(self::TYPES[$this->employment_type] ?? $this->employment_type);
    }
}
