@extends('layouts.site', ['title' => 'Page not found | '.setting('site_name', 'Advent Academy'), 'description' => 'The page you are looking for could not be found.', 'noindex' => true])

@section('content')
<section class="s"><div class="wrap"><h1>{{ setting('not_found_heading', 'Page not found.') }}</h1><p>{{ setting('not_found_text', 'That page has moved or never existed.') }} <a href="{{ url('/') }}"><b>{{ __('Go to the home page') }}</b></a>.</p></div></section>
@endsection
