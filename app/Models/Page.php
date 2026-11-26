<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Visibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'slug', 'is_home', 'meta_title', 'meta_description', 'og_image',
        'blocks', 'is_published', 'in_sitemap', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'is_home' => 'boolean',
            'is_published' => 'boolean',
            'in_sitemap' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function url(): string
    {
        return $this->is_home ? url('/') : url($this->slug);
    }

    /** Blocks that are switched on and inside their date window, in the visitor's language when a translation exists. */
    public function visibleBlocks(): array
    {
        return array_values(array_filter(
            $this->t('blocks') ?? [],
            fn ($block) => ! ($block['data']['hidden'] ?? false)
                && Visibility::isVisible($block['data']['show_from'] ?? null, $block['data']['show_until'] ?? null),
        ));
    }

    protected static function booted(): void
    {
        // Only one page can be the home page
        static::saved(function (Page $page) {
            if ($page->is_home) {
                static::whereKeyNot($page->getKey())->where('is_home', true)->update(['is_home' => false]);
            }
        });
    }
}
