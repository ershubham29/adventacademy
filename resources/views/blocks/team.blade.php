@use('App\Models\TeamMember')
@php
    $groups = array_values(array_filter($data['groups'] ?? []));
    $members = TeamMember::visible()->when($groups, fn ($q) => $q->whereIn('group', $groups))->get();
    $sections = ($data['group_headings'] ?? true)
        ? collect(TeamMember::GROUPS)->map(fn ($label, $key) => [__($label), $members->where('group', $key)])->filter(fn ($s) => $s[1]->isNotEmpty())
        : collect([[null, $members]]);
    $showHeadings = $sections->count() > 1;
@endphp
@if($members->isNotEmpty())
<section class="{{ trim('s '.($data['background'] ?? '')) }}" id="{{ $data['anchor'] ?? 'team' }}"><div class="wrap">@include('blocks._head')
@foreach($sections as [$label, $people])
@if($showHeadings && $label)<h3 class="group-h">{{ $label }}</h3>@endif
<div class="team @if($people->count() === 3) three @endif">
@foreach($people as $m)
<div class="tcard"><div class="ph"><span aria-hidden="true">{{ $m->initials() }}</span>@if($m->photo)<img src="{{ media_url($m->photo) }}" alt="{{ $m->t('name') }}" loading="lazy" decoding="async">@endif</div><h3>{{ $m->t('name') }}</h3>@if($m->t('designation'))<div class="sub">{{ $m->t('designation') }}</div>@endif @if($m->t('qualification'))<p class="qual">{{ $m->t('qualification') }}</p>@endif @if($m->t('bio'))<p>{{ $m->t('bio') }}</p>@endif</div>
@endforeach
</div>
@endforeach
</div></section>
@endif
