<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasTranslations;

    public const GROUPS = [
        'founder' => 'Founders',
        'management' => 'Management & admin',
        'teacher' => 'Teachers',
        'staff' => 'Support staff',
    ];

    protected $fillable = ['name', 'designation', 'group', 'photo', 'qualification', 'bio', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** "Dr. Ravi Kumar Singh" -> "RS" for the photo placeholder. */
    public function initials(): string
    {
        $words = array_values(array_filter(explode(' ', preg_replace('/^(dr|mr|mrs|ms|prof)\.?\s+/i', '', $this->name))));

        return mb_strtoupper(mb_substr($words[0] ?? '', 0, 1).(count($words) > 1 ? mb_substr(end($words), 0, 1) : ''));
    }
}
