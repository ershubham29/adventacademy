<?php

namespace App\Filament\Support;

use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

/** Collapsible "Hindi version" section for models that use App\Models\Concerns\HasTranslations. */
class Hindi
{
    /** @param  array<Component>  $fields  named like 'translations.hi.title' */
    public static function section(array $fields, int $columns = 2): Section
    {
        return Section::make('Hindi version (हिन्दी)')
            ->description('Optional. Shown when a visitor switches the website to Hindi. Empty fields show the English text.')
            ->icon(Heroicon::OutlinedLanguage)
            ->collapsed()
            ->compact()
            ->columns($columns)
            ->columnSpanFull()
            ->schema($fields);
    }
}
