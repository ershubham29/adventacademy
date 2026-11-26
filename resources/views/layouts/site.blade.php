@php
    $siteName = setting('site_name', 'Advent Academy');
    $pageTitle = $title ?? $siteName;
    $pageDescription = $description ?? setting('meta_description');
    $ogImage = media_url($ogImage ?? null) ?? media_url(setting('og_image')) ?? asset('img/og.png');
    $canonical = $canonical ?? url()->current();
    $current = '/'.ltrim(request()->path(), '/');
    $hindi = app()->getLocale() === 'hi';
@endphp
<!doctype html>
<html lang="{{ $hindi ? 'hi-IN' : 'en-IN' }}"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $pageTitle }}</title>
@if($pageDescription)<meta name="description" content="{{ $pageDescription }}">@endif
<link rel="canonical" href="{{ $canonical }}">
@if($noindex ?? false)<meta name="robots" content="noindex">@endif
<meta name="theme-color" content="{{ setting('theme_color', '#2f1b5c') }}">
<meta property="og:type" content="website"><meta property="og:site_name" content="{{ $siteName }}"><meta property="og:title" content="{{ $pageTitle }}">@if($pageDescription)<meta property="og:description" content="{{ $pageDescription }}">@endif<meta property="og:url" content="{{ $canonical }}"><meta property="og:image" content="{{ $ogImage }}"><meta property="og:locale" content="{{ $hindi ? 'hi_IN' : 'en_IN' }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32"><link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml"><link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Montserrat:wght@600;700;800&family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
@stack('head')
{!! setting('head_code') !!}
</head><body data-t-prev="{{ __('Previous') }}" data-t-next="{{ __('Next') }}" data-t-close="{{ __('Close') }}" data-t-viewer="{{ __('Photo viewer') }}">
<a class="skip" href="#main">{{ __('Skip to content') }}</a>
<div class="top"><div class="wrap"><span>{{ setting('topbar_text') }}</span><span class="top-r">@if(setting('social_in_topbar', true))@include('partials.social', ['class' => 'social-top'])@endif @include('partials.lang-switch')<a class="top-call" href="{{ tel_link() }}">{{ __('Call') }} {{ setting('phone_international', '+91 70049 10439') }}</a></span></div></div>
<header class="site"><div class="wrap">
@include('partials.brand', ['home' => true])
<a class="hcall" href="{{ tel_link() }}" aria-label="{{ __('Call') }} {{ setting('phone_display', '70049 10439') }}">@include('partials.icon', ['name' => 'phone'])</a><button class="burger" aria-expanded="false" aria-controls="nav" data-open="{{ __('Menu') }}" data-close="{{ __('Close') }}">{{ __('Menu') }}</button>
<nav class="main" id="nav" aria-label="{{ __('Main') }}"><ul>@foreach(setting('nav_items', []) as $item)@php($path = '/'.ltrim(parse_url($item['url'] ?? '', PHP_URL_PATH) ?? '', '/'))<li><a @if(!empty($item['is_cta'])) class="cta" @endif href="{{ $item['url'] }}"{{ link_attrs($item['url']) }} @if($path === $current && !str_contains($item['url'], '#')) aria-current="page" @endif>{{ loc($item, 'label') }}</a></li>@endforeach<li class="m-only"><a class="mbtn" href="{{ tel_link() }}">{{ __('Call') }} {{ setting('phone_display', '70049 10439') }}</a></li><li class="m-only"><a class="mbtn wa-m" href="{{ wa_link(setting('whatsapp_message')) }}" target="_blank" rel="noopener">{{ __('WhatsApp us') }}</a></li><li class="m-only m-extra">@include('partials.lang-switch', ['class' => 'lang-m'])@include('partials.social')</li></ul></nav>
</div></header>
<main id="main">
@yield('content')
</main>
<footer class="site"><div class="wrap"><div class="fgrid">
<div>@include('partials.brand')<p style="margin-top:18px">{{ setting('tagline') }}<br>{{ setting('footer_about') }}</p>@if(setting('footer_programs'))<p class="fprog">{{ setting('footer_programs') }}</p>@endif @include('partials.social', ['class' => 'social-foot', 'withWhatsapp' => true])@if(setting('instagram_url') && setting('instagram_handle'))<a class="ig" href="{{ setting('instagram_url') }}" target="_blank" rel="noopener">{{ setting('instagram_handle') }}</a>@endif</div>
@foreach(setting('footer_columns', []) as $col)<div><h4>{{ loc($col, 'heading', '') }}</h4><ul>@foreach($col['links'] ?? [] as $link)<li><a href="{{ $link['url'] }}"{{ link_attrs($link['url']) }}>{{ loc($link, 'label') }}</a></li>@endforeach</ul></div>@endforeach
<div><h4>{{ setting('footer_visit_heading', __('Visit us')) }}</h4><ul><li>{{ setting('address') }}</li>@if(setting('maps_url'))<li><a href="{{ setting('maps_url') }}" target="_blank" rel="noopener">{{ __('Get directions') }}</a></li>@endif<li><a href="{{ tel_link() }}">{{ setting('phone_international', '+91 70049 10439') }}</a></li>@if(setting('email'))<li><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li>@endif</ul></div>
</div><div class="fbase"><span>{{ str_replace('{year}', date('Y'), setting('copyright', '© {year} Advent Academy. All rights reserved.')) }}</span><span>{{ setting('footer_middle') }}</span>@if(setting('credit_label'))<span>{{ __('Developed By') }} <a href="{{ setting('credit_url', '#') }}" target="_blank" rel="noopener">{{ setting('credit_label') }}</a></span>@endif</div></div></footer>
<div class="actbar"><a class="call" href="{{ tel_link() }}">@include('partials.icon', ['name' => 'phone']){{ __('Call') }}</a>@if(setting('whatsapp_button', true))<a class="wa" href="{{ wa_link(setting('whatsapp_message')) }}" target="_blank" rel="noopener" aria-label="{{ setting('whatsapp_button_label', __('WhatsApp now')) }}">@include('partials.brand-icon', ['name' => 'whatsapp'])<span>{{ setting('whatsapp_button_label', __('WhatsApp now')) }}</span></a>@endif</div>
@include('partials.popup')
<script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
@stack('scripts')
</body></html>
