<?php
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', fn () => 'Admin Dashboard');
    Route::get('/profile', fn () => 'Admin Profile');
});
