<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    /** A site setting. When the visitor reads the site in Hindi, "{key}_hi" is used if it has been filled in. */
    function setting(string $key, mixed $default = null): mixed
    {
        $locale = app()->getLocale();

        if ($locale !== 'en' && ($translated = Setting::get($key.'_'.$locale)) !== null) {
            return $translated;
        }

        return Setting::get($key, $default);
    }
}

if (! function_exists('loc')) {
    /** A field of a settings array item (menu link, footer column…) in the visitor's language: "label_hi" falls back to "label". */
    function loc(array $item, string $key, mixed $default = null): mixed
    {
        $locale = app()->getLocale();

        if ($locale !== 'en' && filled($item[$key.'_'.$locale] ?? null)) {
            return $item[$key.'_'.$locale];
        }

        return $item[$key] ?? $default;
    }
}

if (! function_exists('youtube_id')) {
    /** Video ID from any YouTube link (watch, youtu.be, shorts, embed, live), or null. */
    function youtube_id(?string $url): ?string
    {
        if (preg_match('~^[\w-]{11}$~', (string) $url)) {
            return $url;
        }

        return preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([\w-]{11})~i', (string) $url, $m) ? $m[1] : null;
    }
}

if (! function_exists('instagram_permalink')) {
    /** Clean https://www.instagram.com/reel/ID/ link for embedding, or null if it isn't a post/reel link. */
    function instagram_permalink(?string $url): ?string
    {
        return preg_match('~instagram\.com/(?:[\w.]+/)?(p|reel|reels|tv)/([\w-]+)~i', (string) $url, $m)
            ? 'https://www.instagram.com/'.(strtolower($m[1]) === 'reels' ? 'reel' : strtolower($m[1])).'/'.$m[2].'/'
            : null;
    }
}

if (! function_exists('locale_url')) {
    /** The current page in another language (the choice is remembered in a cookie). */
    function locale_url(string $locale): string
    {
        return request()->fullUrlWithQuery(['lang' => $locale]);
    }
}

if (! function_exists('inline_html')) {
    /** Admin-entered text that may contain simple inline formatting (bold, italics, links, line breaks). */
    function inline_html(?string $text): HtmlString
    {
        return new HtmlString(strip_tags((string) $text, '<a><b><strong><i><em><br><span><small>'));
    }
}

if (! function_exists('emph')) {
    /** Escape text and turn *words* into <em>words</em> (or another tag) for highlighted headings. */
    function emph(?string $text, string $tag = 'em'): HtmlString
    {
        $escaped = e((string) $text);

        return new HtmlString(preg_replace('/\*(.+?)\*/', "<{$tag}>$1</{$tag}>", $escaped));
    }
}

if (! function_exists('link_attrs')) {
    /** target/rel attributes for links that leave the site. */
    function link_attrs(?string $url): HtmlString
    {
        $external = $url && preg_match('#^https?://#i', $url) && ! str_starts_with($url, url('/'));

        return new HtmlString($external ? ' target="_blank" rel="noopener"' : '');
    }
}

if (! function_exists('media_url')) {
    /** URL for a stored upload, or a path inside public/. */
    function media_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^(https?:)?//#', $path)) {
            return $path;
        }
        if (str_starts_with($path, '/')) {
            return url($path);
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('wa_link')) {
    /** wa.me link to the academy's WhatsApp, optionally with a pre-filled message. */
    function wa_link(?string $text = null): string
    {
        $number = preg_replace('/\D/', '', (string) setting('whatsapp', '917004910439'));

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('tel_link')) {
    function tel_link(): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) setting('phone', '+917004910439'));
    }
}
