<?php
use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    return 'Welcome Admin!';
})->middleware(['auth', 'admin']);
