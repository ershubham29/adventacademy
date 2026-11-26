@use('App\Models\Event')
@php
    $show = $data['show'] ?? 'all';
    $events = match ($show) {
        'upcoming' => Event::upcoming()->get(),
        'past' => Event::past()->get(),
        default => Event::upcoming()->get()->concat(Event::past()->get()),
    };
    if (! empty($data['limit'])) { $events = $events->take((int) $data['limit']); }
@endphp
@if($events->isNotEmpty() || !empty($data['empty_text']))
<section class="{{ trim('s '.($data['background'] ?? '')) }}" id="{{ $data['anchor'] ?? 'events' }}"><div class="wrap">@include('blocks._head')
@if($events->isEmpty())<p class="empty">{{ $data['empty_text'] }}</p>@else
<div class="cards">
@foreach($events as $e)
<a class="ecard" href="{{ $e->url() }}"><div class="eimg">@if($e->coverUrl())<img src="{{ $e->coverUrl() }}" alt="" loading="lazy" decoding="async">@else @include('partials.icon', ['name' => 'calendar'])@endif @if($e->isUpcoming())<span class="tag tag-new">{{ __('Upcoming') }}</span>@endif</div><div class="ebody"><span class="edate">{{ $e->dateRange() }}@if($e->time) · {{ $e->time }}@endif</span><h3>{{ $e->t('title') }}</h3>@if($e->t('location'))<p class="eloc">@include('partials.icon', ['name' => 'pin']){{ $e->t('location') }}</p>@endif @if($e->t('summary'))<p>{{ str($e->t('summary'))->limit(140) }}</p>@endif @if(count($e->photos ?? []))<span class="ephotos">{{ trans_choice(':count photo|:count photos', count($e->photos)) }}</span>@endif</div></a>
@endforeach
</div>
@endif
@include('blocks._more')
</div></section>
@endif
