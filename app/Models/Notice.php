<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Notice extends Model
{
    use HasTranslations;

    public const CATEGORIES = [
        'notice' => 'Notification',
        'news' => 'News',
        'result' => 'Test result',
        'class' => 'Class update',
    ];

    protected $fillable = [
        'title', 'slug', 'category', 'summary', 'body', 'attachment', 'link_url',
        'is_pinned', 'is_active', 'published_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_active' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'date',
        ];
    }

    /** Live notices: active, already published, not expired. Pinned first, then newest. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('published_at', '<=', now())
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', today()->toDateString()))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at');
    }

    public function isVisible(): bool
    {
        return $this->is_active && $this->published_at <= now() && (! $this->expires_at || $this->expires_at->endOfDay()->gte(now()));
    }

    public function isNew(): bool
    {
        return $this->published_at->gte(now()->subDays(7));
    }

    public function categoryLabel(): string
    {
        return __(self::CATEGORIES[$this->category] ?? ucfirst($this->category));
    }

    public function url(): string
    {
        return route('notices.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Notice $notice) {
            $notice->published_at ??= now();
            if (blank($notice->slug)) {
                $notice->slug = static::uniqueSlug($notice->title, $notice->getKey());
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'notice';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
