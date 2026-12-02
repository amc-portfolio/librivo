<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login');
});

Route::middleware('auth')->group(function () {
    Route::view('/home', 'home')->name('home');
    Route::view('/wishlist', 'wishlist')->name('wishlist');
});
