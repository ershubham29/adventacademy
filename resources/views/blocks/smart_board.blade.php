@php($dark = ($data['background'] ?? 'dark-bg') === 'dark-bg')
<section class="{{ trim('s '.($data['background'] ?? 'dark-bg')) }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap split"><div>
@if(!empty($data['kicker']))<div class="kicker">{{ $data['kicker'] }}</div>@endif<h2>{{ $data['heading'] ?? '' }}</h2>
<div class="rich {{ $dark ? 'on-dark' : '' }}">{!! $data['content'] ?? '' !!}</div>
@if(!empty($data['ticks']))<ul class="ticks @unless($dark) light @endunless">@foreach($data['ticks'] as $t)<li>@if(!empty($t['bold']))<b>{{ $t['bold'] }}</b> @endif{{ inline_html($t['text'] ?? '') }}</li>@endforeach</ul>@endif
@if(!empty($data['button_label']))<p style="margin-top:28px">@include('partials.button', ['label' => $data['button_label'], 'url' => $data['button_url'] ?? '#', 'style' => $data['button_style'] ?? 'gold'])</p>@endif</div>
<div><div class="board" role="img" aria-label="{{ $data['board_label'] ?? 'Smart board illustration' }}"><div class="ch">{!! collect(preg_split('/\R/', $data['board_lines'] ?? ''))->map(fn ($l) => (string) emph($l, 'i'))->implode('<br>') !!}</div>@include('partials.logo', ['label' => null])</div></div></div></section>
