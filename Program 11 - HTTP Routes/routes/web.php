<?php
use Illuminate\Support\Facades\Route;

Route::get('/get', fn () => 'GET Request');
Route::post('/post', fn () => 'POST Request');
Route::put('/put', fn () => 'PUT Request');
Route::delete('/delete', fn () => 'DELETE Request');
