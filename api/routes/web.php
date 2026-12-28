<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $frontend = public_path('index.html');

    return is_file($frontend)
        ? response()->file($frontend)
        : ['Laravel' => app()->version()];
});

require __DIR__.'/auth.php';

if (is_file(public_path('index.html'))) {
    Route::get('/{path}', function () {
        return response()->file(public_path('index.html'));
    })->where('path', '(?!management(?:/|$)).*');
}
