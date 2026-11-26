@extends('layouts.site', [
    'title' => $event->t('title').' | '.setting('site_name', 'Advent Academy'),
    'description' => $event->t('summary') ?: str(strip_tags((string) $event->t('description')))->squish()->limit(160)->toString(),
    'ogImage' => $event->cover_image ?: ($event->photos[0] ?? null),
    'canonical' => $event->url(),
])

@section('content')
<section class="phead"><div class="wrap"><div class="crumbs"><a href="{{ url('/') }}">{{ __('Home') }}</a> / <a href="{{ url('/gallery') }}#events">{{ __('Events') }}</a></div>@if($event->isUpcoming())<span class="tag tag-new">{{ __('Upcoming') }}</span>@endif<h1>{{ $event->t('title') }}</h1><p>{{ $event->dateRange() }}@if($event->time) · {{ $event->time }}@endif @if($event->t('location')) · {{ $event->t('location') }}@endif</p></div></section>
<section class="s"><div class="wrap">
<div class="narrow">
@if($event->t('summary'))<p class="lead-p">{{ $event->t('summary') }}</p>@endif
@if($event->t('description'))<div class="rich policy">{!! $event->t('description') !!}</div>@endif
@if($event->isUpcoming())<p class="btns"><a class="btn gold" href="{{ wa_link(__('Hello, I would like to know more about the event:').' '.$event->title) }}" target="_blank" rel="noopener">{{ __('Ask about this event on WhatsApp') }}</a></p>@endif
</div>
@if(count($event->photos ?? []))
<h2 class="related-h">{{ __('Photos') }}</h2>
<div class="gallery" data-lightbox>@foreach($event->photos as $photo)<figure><a href="{{ media_url($photo) }}" data-caption="{{ $event->t('title') }}"><img src="{{ media_url($photo) }}" alt="{{ $event->t('title') }} – {{ __('photo') }} {{ $loop->iteration }}" loading="lazy" decoding="async"></a></figure>@endforeach</div>
@endif
@if($more->isNotEmpty())
<h2 class="related-h">{{ __('More events') }}</h2>
<div class="cards">@foreach($more as $e)<a class="ecard" href="{{ $e->url() }}"><div class="eimg">@if($e->coverUrl())<img src="{{ $e->coverUrl() }}" alt="" loading="lazy">@else @include('partials.icon', ['name' => 'calendar'])@endif</div><div class="ebody"><span class="edate">{{ $e->dateRange() }}</span><h3>{{ $e->t('title') }}</h3></div></a>@endforeach</div>
@endif
</div></section>
@endsection

@push('head')
<script type="application/ld+json">{!! json_encode(array_filter(['@context' => 'https://schema.org', '@type' => 'Event', 'name' => $event->title, 'startDate' => $event->starts_on->toDateString(), 'endDate' => ($event->ends_on ?? $event->starts_on)->toDateString(), 'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode', 'location' => ['@type' => 'Place', 'name' => $event->location ?: setting('site_name'), 'address' => setting('address')], 'image' => $event->coverUrl(), 'description' => $event->summary, 'organizer' => ['@type' => 'Organization', 'name' => setting('site_name'), 'url' => url('/')]]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
