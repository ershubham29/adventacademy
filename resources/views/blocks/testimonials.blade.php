@php
    $types = array_values(array_filter($data['types'] ?? []));
    $items = \App\Models\Testimonial::visible()->when($types, fn ($q) => $q->whereIn('type', $types))
        ->when(!empty($data['limit']), fn ($q) => $q->limit((int) $data['limit']))->get();
@endphp
@if($items->isNotEmpty())
<section class="{{ trim('s '.($data['background'] ?? 'alt-bg')) }}" id="{{ $data['anchor'] ?? 'testimonials' }}"><div class="wrap">@include('blocks._head')
<div class="testi" data-scroller tabindex="0" role="region" aria-label="{{ __('Testimonials') }}">
@foreach($items as $t)
<figure class="qcard">@if($t->rating)<div class="stars" role="img" aria-label="{{ $t->rating }} / 5">{{ str_repeat('★', $t->rating) }}<span>{{ str_repeat('★', 5 - $t->rating) }}</span></div>@endif<blockquote>{{ $t->t('quote') }}</blockquote><figcaption>@if($t->photo)<img src="{{ media_url($t->photo) }}" alt="" loading="lazy">@else<span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($t->t('name'), 0, 1)) }}</span>@endif<span><b>{{ $t->t('name') }}</b><small>{{ $t->typeLabel() }}@if($t->t('detail')) · {{ $t->t('detail') }}@endif</small></span></figcaption></figure>
@endforeach
</div>
</div></section>
@endif
