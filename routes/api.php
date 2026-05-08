<?php

use Illuminate\Support\Facades\Route;
use Misakstvanu\MapySuggest\Http\Controllers\SuggestController;

Route::get('/suggest',  [SuggestController::class, 'suggest'])->name('suggest');
Route::get('/geocode',  [SuggestController::class, 'geocode'])->name('geocode');
Route::get('/rgeocode', [SuggestController::class, 'reverseGeocode'])->name('rgeocode');

