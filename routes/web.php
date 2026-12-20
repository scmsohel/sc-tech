<?php

use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\DocsController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\OrderController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\ShowcaseController;
use App\Http\Controllers\Site\StoreController;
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

// Digital store (closed until switched on in Admin > Settings).
Route::get('/store', [StoreController::class, 'index'])->name('store');
Route::get('/store/{slug}', [StoreController::class, 'show'])->name('store.show');
Route::get('/store/{slug}/checkout', [StoreController::class, 'checkout'])->name('store.checkout');
Route::post('/store/{slug}/checkout', [StoreController::class, 'placeOrder'])->middleware('throttle:12,1')->name('store.order');

// Customer order pages (no account: the secret link is the key).
Route::get('/orders/track', [OrderController::class, 'trackForm'])->name('orders.track');
Route::post('/orders/track', [OrderController::class, 'track'])->middleware('throttle:10,1');
Route::get('/orders/{token}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{token}/payment', [OrderController::class, 'submitPayment'])->middleware('throttle:12,1')->name('orders.payment');
Route::get('/orders/{token}/download/{index}', [OrderController::class, 'download'])->middleware('throttle:30,1')->whereNumber('index')->name('orders.download');
Route::view('/contact', 'site.contact')->name('contact');

// For uptime monitors: 200 when the database and cache answer, 503 otherwise. No details are shown.
Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        \Illuminate\Support\Facades\Cache::put('sctech.health', 1, 10);
        $ok = \Illuminate\Support\Facades\Cache::get('sctech.health') === 1;
    } catch (\Throwable) {
        $ok = false;
    }

    return response()->json(['status' => $ok ? 'ok' : 'error'], $ok ? 200 : 503);
})->name('health');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Preview of buttons, cards, colours. Only on local/dev installs, never in production.
if (app()->environment('local')) {
    Route::view('/design-system', 'design-system')->name('design-system');
}
