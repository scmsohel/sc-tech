<?php

use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\DocsController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\ShowcaseController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Projects, bots and services: /projects, /projects/{slug}, /bots ..., /services ...
foreach (ShowcaseController::TYPES as $type => [$prefix]) {
    Route::get("/{$prefix}", [ShowcaseController::class, 'index'])->defaults('type', $type)->name("{$prefix}.index");
    Route::get("/{$prefix}/{slug}", [ShowcaseController::class, 'show'])->defaults('type', $type)->name("{$prefix}.show");
}

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/docs', [DocsController::class, 'index'])->name('docs.index');
Route::get('/docs/{slug}', [DocsController::class, 'show'])->name('docs.show');

Route::view('/store', 'site.store')->name('store');
Route::view('/contact', 'site.contact')->name('contact');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Preview of buttons, cards, colours. Only on local/dev installs, never in production.
if (app()->environment('local')) {
    Route::view('/design-system', 'design-system')->name('design-system');
}
