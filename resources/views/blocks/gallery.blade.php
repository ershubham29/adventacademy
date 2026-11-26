@php
    $images = \App\Models\GalleryImage::visible()->when(!empty($data['limit']), fn ($q) => $q->limit((int) $data['limit']))->get();
    $albums = ($data['show_albums'] ?? true) ? $images->pluck('album')->filter()->unique()->values() : collect();
@endphp
@if($images->isNotEmpty())
<section class="{{ trim('s '.($data['background'] ?? 'alt-bg')) }}" id="{{ $data['anchor'] ?? 'gallery' }}"><div class="wrap">@include('blocks._head')
@if($albums->count() > 1)<div class="tabs" data-filter role="group" aria-label="{{ __('Albums') }}"><button type="button" aria-pressed="true" data-album="">{{ __('All') }}</button>@foreach($albums as $album)<button type="button" aria-pressed="false" data-album="{{ $album }}">{{ $album }}</button>@endforeach</div>@endif
<div class="gallery" data-lightbox>
@foreach($images as $img)<figure @if($img->album) data-album="{{ $img->album }}" @endif><a href="{{ $img->url() }}" data-caption="{{ $img->caption }}"><img src="{{ $img->url() }}" alt="{{ $img->alt ?? $img->caption ?? '' }}" loading="lazy" decoding="async"></a>@if($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif</figure>@endforeach
</div>
@include('blocks._more')
</div></section>
@endif
