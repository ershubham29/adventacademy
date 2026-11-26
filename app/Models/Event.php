<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'slug', 'starts_on', 'ends_on', 'time', 'location',
        'cover_image', 'summary', 'description', 'photos', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'photos' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Events that have not finished yet, soonest first. */
    public function scopeUpcoming(Builder $query): Builder
    {
        $today = today()->toDateString();

        return $query->visible()
            ->where(fn ($q) => $q->where('starts_on', '>=', $today)->orWhere('ends_on', '>=', $today))
            ->orderBy('starts_on');
    }

    /** Finished events, most recent first. */
    public function scopePast(Builder $query): Builder
    {
        $today = today()->toDateString();

        return $query->visible()
            ->where('starts_on', '<', $today)
            ->where(fn ($q) => $q->whereNull('ends_on')->orWhere('ends_on', '<', $today))
            ->orderByDesc('starts_on');
    }

    public function isUpcoming(): bool
    {
        return ($this->ends_on ?? $this->starts_on)->endOfDay()->gte(now());
    }

    /** "12 Dec 2026" or "12 – 14 Dec 2026". */
    public function dateRange(): string
    {
        if (! $this->ends_on || $this->ends_on->isSameDay($this->starts_on)) {
            return $this->starts_on->translatedFormat('j M Y');
        }

        $from = $this->starts_on->isSameMonth($this->ends_on) ? $this->starts_on->translatedFormat('j') : $this->starts_on->translatedFormat('j M');

        return $from.' – '.$this->ends_on->translatedFormat('j M Y');
    }

    public function coverUrl(): ?string
    {
        return media_url($this->cover_image ?: ($this->photos[0] ?? null));
    }

    public function url(): string
    {
        return route('events.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Event $event) {
            if (blank($event->slug)) {
                $base = Str::slug($event->title) ?: 'event';
                $slug = $base;
                for ($i = 2; static::where('slug', $slug)->whereKeyNot($event->getKey() ?? 0)->exists(); $i++) {
                    $slug = $base.'-'.$i;
                }
                $event->slug = $slug;
            }
        });
    }
}
