@extends('layouts.site', [
    'title' => __('Blog').' | '.setting('site_name', 'Advent Academy'),
    'description' => __('Articles, study tips and news from :name.', ['name' => setting('site_name', 'Advent Academy')]),
    'canonical' => $posts->currentPage() > 1 ? $posts->url($posts->currentPage()) : route('blog.index'),
])

@section('content')
<section class="phead"><div class="wrap"><div class="crumbs"><a href="{{ url('/') }}">{{ __('Home') }}</a> / {{ __('Blog') }}</div><h1>{{ __('Blog') }}</h1><p>{{ __('Articles, study tips and news from :name.', ['name' => setting('site_name', 'Advent Academy')]) }}</p></div></section>
<section class="s"><div class="wrap">
@if($posts->isEmpty())<p class="empty">{{ __('No posts yet. Please check back soon.') }}</p>@else
<div class="cards">@foreach($posts as $p)@include('blog._card')@endforeach</div>
@if($posts->hasPages())<nav class="pager" aria-label="{{ __('Pages') }}">@if($posts->previousPageUrl())<a class="btn line-dark" href="{{ $posts->previousPageUrl() }}">← {{ __('Newer') }}</a>@endif @if($posts->nextPageUrl())<a class="btn line-dark" href="{{ $posts->nextPageUrl() }}">{{ __('Older') }} →</a>@endif</nav>@endif
@endif
</div></section>
@endsection
