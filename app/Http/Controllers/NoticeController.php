<?php

namespace App\Http\Controllers;

use App\Models\Notice;

class NoticeController extends Controller
{
    public function show(Notice $notice)
    {
        abort_unless($notice->isVisible(), 404);

        $related = Notice::visible()->whereKeyNot($notice->getKey())->limit(4)->get();

        return view('notices.show', compact('notice', 'related'));
    }
}
