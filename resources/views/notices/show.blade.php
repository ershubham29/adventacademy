@extends('layouts.site', [
    'title' => $notice->t('title').' | '.setting('site_name', 'Advent Academy'),
    'description' => $notice->t('summary') ?: str(strip_tags((string) $notice->t('body')))->squish()->limit(160)->toString(),
    'canonical' => $notice->url(),
])

@section('content')
<section class="phead"><div class="wrap"><div class="crumbs"><a href="{{ url('/') }}">{{ __('Home') }}</a> / <a href="{{ url('/notices') }}">{{ __('Notice board') }}</a></div><span class="tag tag-{{ $notice->category }}">{{ $notice->categoryLabel() }}</span><h1>{{ $notice->t('title') }}</h1><p><time datetime="{{ $notice->published_at->toIso8601String() }}">{{ $notice->published_at->translatedFormat('j F Y') }}</time></p></div></section>
<section class="s"><div class="wrap narrow">
@if($notice->t('summary'))<p class="lead-p">{{ $notice->t('summary') }}</p>@endif
@if($notice->t('body'))<div class="rich policy">{!! $notice->t('body') !!}</div>@endif
@if($notice->attachment || $notice->link_url)<p class="btns">@if($notice->attachment)<a class="btn dark" href="{{ media_url($notice->attachment) }}" target="_blank" rel="noopener">{{ __('Download') }} ({{ strtoupper(pathinfo($notice->attachment, PATHINFO_EXTENSION)) }})</a>@endif @if($notice->link_url)<a class="btn gold" href="{{ $notice->link_url }}"{{ link_attrs($notice->link_url) }}>{{ __('Open link') }}</a>@endif</p>@endif
@if(str_ends_with(strtolower((string) $notice->attachment), '.pdf'))<object class="pdf" data="{{ media_url($notice->attachment) }}" type="application/pdf" aria-label="{{ $notice->t('title') }}"></object>@elseif($notice->attachment)<img class="ntc-img" src="{{ media_url($notice->attachment) }}" alt="{{ $notice->t('title') }}">@endif
<p class="share"><a class="btn line-dark" href="https://wa.me/?text={{ rawurlencode($notice->t('title').' '.$notice->url()) }}" target="_blank" rel="noopener">@include('partials.brand-icon', ['name' => 'whatsapp']){{ __('Share on WhatsApp') }}</a> <a class="btn txt-dark" href="{{ url('/notices') }}">← {{ __('All notices') }}</a></p>
@if($related->isNotEmpty())
<h2 class="related-h">{{ __('More notices') }}</h2>
<ul class="notices">@foreach($related as $n)<li class="ntc"><time datetime="{{ $n->published_at->toDateString() }}"><b>{{ $n->published_at->format('d') }}</b><span>{{ $n->published_at->translatedFormat('M Y') }}</span></time><div class="ntc-b"><div class="ntc-meta"><span class="tag tag-{{ $n->category }}">{{ $n->categoryLabel() }}</span></div><h3><a href="{{ $n->url() }}">{{ $n->t('title') }}</a></h3></div></li>@endforeach</ul>
@endif
</div></section>
@endsection

@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $notice->t('title'), 'datePublished' => $notice->published_at->toIso8601String(), 'dateModified' => $notice->updated_at->toIso8601String(), 'publisher' => ['@type' => 'Organization', 'name' => setting('site_name')]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
