<?php
use Illuminate\Support\Facades\Route;

Route::get('/loops', function () {
    return view('loops', ['names' => ['Amit', 'Riya', 'Rahul']]);
});
