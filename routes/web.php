<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacebookController;

Route::get('/', [FacebookController::class, 'index'])->name('home');

Route::get('/auth/facebook/redirect', [FacebookController::class, 'redirect'])
    ->name('facebook.redirect');

Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])
    ->name('facebook.callback');
