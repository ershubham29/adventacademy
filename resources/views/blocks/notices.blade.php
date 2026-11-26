@use('App\Models\Notice')
@php
    $anchor = $data['anchor'] ?? 'notices';
    $limit = (int) ($data['limit'] ?? 0);
    $fixed = $data['category'] ?? null;
    $tabs = !empty($data['show_filters']) && ! $fixed;
    $chosen = $tabs && is_string(request('category')) && isset(Notice::CATEGORIES[request('category')]) ? request('category') : null;
    $query = Notice::visible()->when($fixed ?: $chosen, fn ($q, $c) => $q->where('category', $c));
    $notices = $limit ? $query->limit($limit)->get() : $query->simplePaginate(15)->withQueryString()->fragment($anchor);
    $dark = str_contains($data['background'] ?? '', 'dark');
@endphp
@if(! ($limit && $notices->isEmpty()))
<section class="{{ trim('s '.($data['background'] ?? '')) }}" id="{{ $anchor }}"><div class="wrap">@include('blocks._head')
@if($tabs)<nav class="tabs" aria-label="{{ __('Filter notices') }}"><a href="{{ request()->url() }}#{{ $anchor }}" @if(! $chosen) aria-current="true" @endif>{{ __('All') }}</a>@foreach(Notice::CATEGORIES as $key => $label)<a href="{{ request()->url() }}?category={{ $key }}#{{ $anchor }}" @if($chosen === $key) aria-current="true" @endif>{{ __($label) }}</a>@endforeach</nav>@endif
@if($notices->isEmpty())<p class="empty">{{ $data['empty_text'] ?? __('No notices right now. Please check back soon.') }}</p>@else
<ul class="notices">
@foreach($notices as $n)
<li class="ntc @if($n->is_pinned) pinned @endif"><time datetime="{{ $n->published_at->toDateString() }}"><b>{{ $n->published_at->format('d') }}</b><span>{{ $n->published_at->translatedFormat('M Y') }}</span></time><div class="ntc-b"><div class="ntc-meta"><span class="tag tag-{{ $n->category }}">{{ $n->categoryLabel() }}</span>@if($n->is_pinned)<span class="tag tag-pin">{{ __('Pinned') }}</span>@endif @if($n->isNew())<span class="tag tag-new">{{ __('New') }}</span>@endif</div><h3><a href="{{ $n->url() }}">{{ $n->t('title') }}</a></h3>@if($n->t('summary'))<p>{{ $n->t('summary') }}</p>@endif</div>@if($n->attachment)<a class="ntc-file" href="{{ media_url($n->attachment) }}" target="_blank" rel="noopener" aria-label="{{ __('Download') }}: {{ $n->t('title') }}">{{ strtoupper(pathinfo($n->attachment, PATHINFO_EXTENSION)) }}</a>@endif</li>
@endforeach
</ul>
@if(! $limit && $notices->hasPages())<nav class="pager" aria-label="{{ __('Pages') }}">@if($notices->previousPageUrl())<a class="btn line-dark" href="{{ $notices->previousPageUrl() }}">← {{ __('Newer') }}</a>@endif @if($notices->nextPageUrl())<a class="btn line-dark" href="{{ $notices->nextPageUrl() }}">{{ __('Older') }} →</a>@endif</nav>@endif
@endif
@include('blocks._more')
</div></section>
@endif
