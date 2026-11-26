{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($pages as $page)
<url><loc>{{ $page->is_home ? url('/').'/' : $page->url() }}</loc><lastmod>{{ $page->updated_at->toAtomString() }}</lastmod></url>
@endforeach
@foreach($notices as $notice)
<url><loc>{{ $notice->url() }}</loc><lastmod>{{ $notice->updated_at->toAtomString() }}</lastmod></url>
@endforeach
@foreach($events as $event)
<url><loc>{{ $event->url() }}</loc><lastmod>{{ $event->updated_at->toAtomString() }}</lastmod></url>
@endforeach
</urlset>
