<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
// Route::post('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('search');
Route::post('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('chat.send');

