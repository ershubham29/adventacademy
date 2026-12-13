<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasTranslations;

    protected $fillable = [
        'title', 'slug', 'author', 'cover_image', 'excerpt', 'body', 'is_active', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /** Live posts: active and already published, newest first. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    public function isVisible(): bool
    {
        return $this->is_active && $this->published_at && $this->published_at->lte(now());
    }

    /** The excerpt, or the start of the body when no excerpt was written. */
    public function summary(int $limit = 160): string
    {
        return $this->t('excerpt') ?: str(strip_tags((string) $this->t('body')))->squish()->limit($limit)->toString();
    }

    /** Estimated reading time in minutes (about 200 words a minute). */
    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->t('body'))) / 200));
    }

    public function coverUrl(): ?string
    {
        return media_url($this->cover_image);
    }

    public function url(): string
    {
        return route('blog.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            $post->published_at ??= now();

            if (blank($post->slug)) {
                $base = Str::slug($post->title) ?: 'post';
                $slug = $base;
                for ($i = 2; static::where('slug', $slug)->whereKeyNot($post->getKey() ?? 0)->exists(); $i++) {
                    $slug = $base.'-'.$i;
                }
                $post->slug = $slug;
            }
        });
    }
}
