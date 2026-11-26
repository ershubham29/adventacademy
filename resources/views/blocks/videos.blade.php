@php
    $videos = collect($data['items'] ?? [])->map(fn ($v) => ['id' => youtube_id($v['url'] ?? null), 'title' => $v['title'] ?? null])->filter(fn ($v) => $v['id']);
@endphp
@if($videos->isNotEmpty())
<section class="{{ trim('s '.($data['background'] ?? '')) }}" id="{{ $data['anchor'] ?? 'videos' }}"><div class="wrap">@include('blocks._head')
<div class="vids">
@foreach($videos as $v)
<figure class="vid"><a class="yt" href="https://www.youtube.com/watch?v={{ $v['id'] }}" data-id="{{ $v['id'] }}" data-title="{{ $v['title'] }}" target="_blank" rel="noopener"><img src="https://i.ytimg.com/vi/{{ $v['id'] }}/hqdefault.jpg" alt="" loading="lazy" decoding="async" width="480" height="360"><span class="play" aria-hidden="true"></span><span class="sr">{{ __('Play video') }}@if($v['title']): {{ $v['title'] }}@endif</span></a>@if($v['title'])<figcaption>{{ $v['title'] }}</figcaption>@endif</figure>
@endforeach
</div>
@if(($data['channel_button'] ?? true) && setting('youtube_url'))<p class="more"><a class="btn {{ str_contains($data['background'] ?? '', 'dark') ? 'gold' : 'dark' }}" href="{{ setting('youtube_url') }}" target="_blank" rel="noopener">{{ __('Visit our YouTube channel') }}</a></p>@endif
</div></section>
@endif
