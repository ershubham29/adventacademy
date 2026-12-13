<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

// Old static site URLs -> clean URLs
Route::get('/{slug}.html', [PageController::class, 'legacy'])->where('slug', '[a-z0-9\-]+');

Route::middleware(SetLocale::class)->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');

    Route::post('/enquiry', [EnquiryController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('enquiry.store');

    Route::post('/careers/apply', [CareerController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('careers.apply');

    Route::get('/notices/{notice}', [NoticeController::class, 'show'])->name('notices.show');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

    // CMS pages (keep last so it doesn't swallow other routes)
    Route::get('/{slug}', [PageController::class, 'show'])
        ->where('slug', '^(?!admin|livewire|filament|storage|up)[a-z0-9\-]+$')
        ->name('page');
});
