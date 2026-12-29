<?php
use Illuminate\Support\Facades\Route;

Route::get('/display', function () {
    return view('display', ['name' => 'Student']);
});
