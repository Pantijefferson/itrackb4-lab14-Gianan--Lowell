<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/whoami', function () {
    return 'Lowell T. Gianan | 2020-05213 | Block 4C | ITRACKB4 Laravel 12';
});


Route::get('/comics/feature', [ComicController::class, 'feature'])
    ->name('comics.feature');


Route::get('/comics/filter/{value?}', function ($value = null) {
    if ($value === null) {
        return redirect()->route('comics.index');
    }

    return redirect()->route('comics.index', [
        'genre' => $value,
    ]);
})->name('comics.filter');


Route::resource('comics', ComicController::class);