@extends('layouts.site', [
    'title' => $post->t('title').' | '.setting('site_name', 'Advent Academy'),
    'description' => $post->summary(),
    'ogImage' => $post->cover_image,
    'canonical' => $post->url(),
])

@section('content')
<section class="phead"><div class="wrap"><div class="crumbs"><a href="{{ url('/') }}">{{ __('Home') }}</a> / <a href="{{ route('blog.index') }}">{{ __('Blog') }}</a></div><h1>{{ $post->t('title') }}</h1><p><time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>@if($post->author) · {{ $post->author }}@endif · {{ trans_choice(':count min read|:count min read', $post->readingMinutes()) }}</p></div></section>
<section class="s"><div class="wrap">
<article class="narrow">
@if($post->coverUrl())<img class="post-cover" src="{{ $post->coverUrl() }}" alt="{{ $post->t('title') }}">@endif
@if($post->t('excerpt'))<p class="lead-p">{{ $post->t('excerpt') }}</p>@endif
@if($post->t('body'))<div class="rich policy">{!! $post->t('body') !!}</div>@endif
@include('partials.share', ['title' => $post->t('title'), 'url' => $post->url()])
<p><a class="btn txt-dark" href="{{ route('blog.index') }}">← {{ __('All posts') }}</a></p>
</article>
@if($more->isNotEmpty())
<h2 class="related-h">{{ __('More posts') }}</h2>
<div class="cards">@foreach($more as $p)@include('blog._card')@endforeach</div>
@endif
</div></section>
@endsection

@push('head')
<meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
<script type="application/ld+json">{!! json_encode(array_filter(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $post->t('title'), 'description' => $post->summary(), 'image' => $post->coverUrl(), 'datePublished' => $post->published_at->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String(), 'author' => $post->author ? ['@type' => 'Person', 'name' => $post->author] : ['@type' => 'Organization', 'name' => setting('site_name')], 'publisher' => ['@type' => 'Organization', 'name' => setting('site_name'), 'url' => url('/')], 'mainEntityOfPage' => $post->url()]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
