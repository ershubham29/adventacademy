@php($banners = \App\Models\Banner::visible()->get())
@if($banners->isNotEmpty())
<section class="{{ trim('banners '.($data['background'] ?? '')) }}" aria-label="{{ __('Promotions') }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap">
<div class="bn" @if($banners->count() > 1) data-slider data-interval="{{ max(2, (int) ($data['interval'] ?? 5)) }}" @endif>
<div class="bn-track">
@foreach($banners as $i => $b)
<div class="bn-slide" @if($banners->count() > 1) role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $banners->count() }}" @endif>@if($b->link_url)<a href="{{ $b->link_url }}"{{ link_attrs($b->link_url) }}>@endif<picture>@if($b->mobile_image)<source media="(max-width: 640px)" srcset="{{ media_url($b->mobile_image) }}">@endif<img class="{{ $b->mobile_image ? 'has-m' : '' }}" src="{{ media_url($b->image) }}" alt="{{ $b->title }}" @if($i) loading="lazy" @else fetchpriority="high" @endif decoding="async"></picture>@if($b->link_url)</a>@endif</div>
@endforeach
</div>
</div>
</div></section>
@endif
