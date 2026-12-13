<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Notice;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        $page = Page::published()->where('is_home', true)->firstOrFail();

        return view('page', compact('page'));
    }

    public function show(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        if ($page->is_home) {
            return redirect('/', 301);
        }

        return view('page', compact('page'));
    }

    /** Old static-site URLs (about.html, index.html…) permanently redirect to the new clean URLs. */
    public function legacy(string $slug)
    {
        return redirect($slug === 'index' ? '/' : '/'.$slug, 301);
    }

    public function sitemap(): Response
    {
        $pages = Page::published()->where('in_sitemap', true)->orderByDesc('is_home')->orderBy('sort_order')->get();

        $notices = Notice::visible()->get();
        $events = Event::visible()->get();
        $posts = Post::visible()->get();

        return response()->view('sitemap', compact('pages', 'notices', 'events', 'posts'))->header('Content-Type', 'application/xml');
    }
}
