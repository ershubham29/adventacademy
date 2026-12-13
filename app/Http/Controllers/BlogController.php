<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::visible()->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->isVisible(), 404);

        $more = Post::visible()->whereKeyNot($post->getKey())->limit(3)->get();

        return view('blog.show', compact('post', 'more'));
    }
}
