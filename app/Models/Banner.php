<?php

namespace App\Models;

use App\Support\Visibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'image', 'mobile_image', 'link_url', 'show_from', 'show_until', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'show_from' => 'date',
            'show_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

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
