<?php

namespace App\Models\Concerns;

/**
 * Optional per-language copies of a model's text, stored as
 * translations = {"hi": {"title": "…", "body": "…"}}. Empty values fall back to English.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(['translations' => 'array']);
        $this->mergeFillable(['translations']);
    }

    /** The attribute in the visitor's language, or the English original. */
    public function t(string $attribute): mixed
    {
        $locale = app()->getLocale();

        if ($locale !== 'en') {
            $value = data_get($this->translations, $locale.'.'.$attribute);

            if (is_array($value) ? $value !== [] : trim(strip_tags((string) $value)) !== '') {
                return $value;
            }
        }

        return $this->getAttribute($attribute);
    }
}
