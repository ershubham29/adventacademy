<section class="{{ trim('s '.($data['background'] ?? '')) }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap split top-al"><div>@if(!empty($data['kicker']))<div class="kicker">{{ $data['kicker'] }}</div>@endif<h2>{{ $data['heading'] ?? '' }}</h2></div>
<div class="rich">{!! $data['content'] ?? '' !!}</div></div></section>
