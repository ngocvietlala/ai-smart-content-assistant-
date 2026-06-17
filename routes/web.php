<?php

use App\Http\Controllers\TextOptimizerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TextOptimizerController::class, 'index']);
Route::post('/optimize', [TextOptimizerController::class, 'process'])
    ->middleware('throttle:60,1')
    ->name('optimize');
