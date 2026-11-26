@extends('layouts.site', [
    'title' => $page->t('meta_title') ?: $page->t('title').' | '.setting('site_name', 'Advent Academy'),
    'description' => $page->t('meta_description') ?: $page->meta_description,
    'ogImage' => $page->og_image,
    'canonical' => $page->url(),
])

@if($page->is_home)
@push('head')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => ['EducationalOrganization', 'LocalBusiness'],
    'name' => setting('site_name'),
    'url' => url('/').'/',
    'logo' => asset('apple-touch-icon.png'),
    'image' => media_url(setting('og_image')) ?? asset('img/og.png'),
    'slogan' => setting('tagline'),
    'telephone' => setting('phone'),
    'email' => setting('email'),
    'description' => setting('schema_description'),
    'address' => array_filter([
        '@type' => 'PostalAddress',
        'streetAddress' => setting('address_street'),
        'addressLocality' => setting('address_locality'),
        'addressRegion' => setting('address_region'),
        'postalCode' => setting('address_postcode'),
        'addressCountry' => 'IN',
    ]),
    'areaServed' => setting('address_city', 'Patna'),
    'knowsAbout' => setting('schema_knows_about', []),
    'sameAs' => array_values(array_filter([setting('instagram_url'), setting('facebook_url'), setting('youtube_url'), setting('x_url'), setting('linkedin_url'), setting('telegram_url')])),
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endif

@section('content')
@foreach($page->visibleBlocks() as $block)
@includeIf('blocks.'.$block['type'], ['data' => $block['data'] ?? [], 'page' => $page])
@endforeach
@endsection
