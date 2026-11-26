<section class="{{ trim('s '.($data['background'] ?? '')) }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap">@include('blocks._head')
<div class="prog">
@foreach($data['items'] ?? [] as $i => $item)
<a class="row" href="{{ $item['url'] ?? '#' }}"><div class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div><h3>{{ $item['title'] ?? '' }}@if(!empty($item['subtitle']))<small>{{ $item['subtitle'] }}</small>@endif @if(!empty($item['badge']))<span class="badge">{{ $item['badge'] }}</span>@endif</h3><p>{{ inline_html($item['description'] ?? '') }}</p><div class="go">→</div></a>
@endforeach
</div></div></section>
