<?php
use Illuminate\Support\Facades\Route;

Route::get('/conditions', function () {
    return view('conditions', ['marks' => 80, 'grade' => 'A']);
});
