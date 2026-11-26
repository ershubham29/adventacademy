<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Visibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'anchor', 'label', 'label_caption', 'badge', 'description',
        'subjects', 'features', 'plans', 'button_label', 'button_url',
        'show_from', 'show_until', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'subjects' => 'array',
            'features' => 'array',
            'plans' => 'array',
            'show_from' => 'date',
            'show_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** Active courses whose date window includes today, in display order. */
    public function scopeVisible(Builder $query): Builder
    {
        $today = today()->toDateString();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('show_from')->orWhere('show_from', '<=', $today))
            ->where(fn ($q) => $q->whereNull('show_until')->orWhere('show_until', '>=', $today))
            ->orderBy('sort_order');
    }

    public function isCurrentlyVisible(): bool
    {
        return $this->is_active && Visibility::isVisible($this->show_from, $this->show_until);
    }
}
