@php
    $posts = collect($data['items'] ?? [])->map(fn ($i) => instagram_permalink(is_array($i) ? ($i['url'] ?? null) : $i))->filter()->values();
@endphp
@if($posts->isNotEmpty())
<section class="{{ trim('s '.($data['background'] ?? '')) }}" id="{{ $data['anchor'] ?? 'instagram' }}"><div class="wrap">@include('blocks._head')
<div class="reels" data-instagram>
@foreach($posts as $url)
<blockquote class="instagram-media" data-instgrm-permalink="{{ $url }}?utm_source=ig_embed" data-instgrm-version="14"><a href="{{ $url }}" target="_blank" rel="noopener">@include('partials.brand-icon', ['name' => 'instagram']){{ __('View this reel on Instagram') }}</a></blockquote>
@endforeach
</div>
@if(($data['follow_button'] ?? true) && setting('instagram_url'))<p class="more"><a class="btn {{ str_contains($data['background'] ?? '', 'dark') ? 'gold' : 'dark' }}" href="{{ setting('instagram_url') }}" target="_blank" rel="noopener">{{ __('Follow us on Instagram') }}@if(setting('instagram_handle')) {{ setting('instagram_handle') }}@endif</a></p>@endif
</div></section>
@endif
