<section class="hero" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap"><div>
@if(!empty($data['eyebrow']))<div class="eyebrow">{{ $data['eyebrow'] }}</div>@endif
<h1>{{ emph($data['heading'] ?? '') }}</h1>
@if(!empty($data['lead']))<p class="lead">@if(!empty($data['lead_short']))<span class="full">{{ $data['lead'] }}</span><span class="short">{{ $data['lead_short'] }}</span>@else{{ $data['lead'] }}@endif</p>@endif
@if(!empty($data['buttons']))<div class="btns">@foreach($data['buttons'] as $b)@include('partials.button', ['label' => $b['label'] ?? null, 'url' => $b['url'] ?? null, 'style' => $b['style'] ?? 'gold'])@endforeach</div>@endif
</div><div class="hero-art">@include('partials.logo', ['label' => null])@if(!empty($data['art_tag']))<div class="tag">{!! nl2br(e($data['art_tag'])) !!}</div>@endif</div></div></section>
