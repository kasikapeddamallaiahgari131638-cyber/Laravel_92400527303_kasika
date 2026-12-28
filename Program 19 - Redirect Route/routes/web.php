<?php
use Illuminate\Support\Facades\Route;

Route::get('/first', fn () => redirect('/second'));
Route::get('/second', fn () => 'Welcome to Second Page');
