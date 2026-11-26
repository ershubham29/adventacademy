@php($courses = \App\Models\Course::visible()->get())
<section class="{{ trim('s '.($data['background'] ?? '')) }}" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif><div class="wrap">@include('blocks._head')
@foreach($courses as $course)
<div class="courseblock" @if($course->anchor) id="{{ $course->anchor }}" @endif @if($course->show_until) data-until="{{ $course->show_until->toDateString() }}" @endif><div class="lab">{{ $course->label }}@if($course->label_caption)<small>{{ $course->t('label_caption') }}</small>@endif</div><div>
@if($course->badge)<span class="badge">{{ $course->t('badge') }}</span>@endif<h2>{{ $course->t('title') }}</h2>@if($course->t('description'))<div class="rich">{!! $course->t('description') !!}</div>@endif
@if($course->subjects)<div class="chips">@foreach($course->t('subjects') as $s)<span>{{ $s }}</span>@endforeach</div>@endif
@if($course->plans)<ul class="plans">@foreach($course->t('plans') as $plan)<li><b>{{ $plan['price'] ?? '' }}</b>{{ $plan['text'] ?? '' }}</li>@endforeach</ul>@endif
@if($course->t('features'))<ul class="cols2">@foreach($course->t('features') as $f)<li>{{ $f }}</li>@endforeach</ul>@endif
@if($course->button_label && $course->button_url)<p style="margin-top:20px">@include('partials.button', ['label' => $course->t('button_label'), 'url' => $course->button_url, 'style' => 'dark'])</p>@endif</div></div>
@endforeach
</div></section>
