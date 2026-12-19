<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// Preview of buttons, cards, colours. Only on local/dev installs, never in production.
if (app()->environment('local')) {
    Route::view('/design-system', 'design-system')->name('design-system');
}
