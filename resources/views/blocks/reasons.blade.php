<section class="{{ trim('s '.($data['background'] ?? '')) }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap">@include('blocks._head')<div class="reasons">
@foreach($data['items'] ?? [] as $i => $item)
<div class="reason"><div class="n">{{ $item['marker'] ?? $i + 1 }}</div><div><h3>{{ $item['title'] ?? '' }}</h3><p>{{ inline_html($item['text'] ?? '') }}</p></div></div>
@endforeach
</div></div></section>
