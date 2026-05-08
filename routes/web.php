<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->file(public_path('index.html'));
})->name('home');

Route::get('/cabinet', function () {
    return response()->file(public_path('cabinet.html'));
})->name('cabinet');

Route::get('/{page}.html', function (string $page) {
    $path = public_path($page . '.html');

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->where('page', '[A-Za-z0-9_-]+');
