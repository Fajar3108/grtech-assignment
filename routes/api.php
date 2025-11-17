<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/daily-quotes/fetch', [App\Http\Controllers\DailyQuoteController::class, 'fetchQuotes']);
