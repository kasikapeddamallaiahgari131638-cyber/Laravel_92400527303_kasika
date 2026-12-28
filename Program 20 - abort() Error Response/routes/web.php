<?php
use Illuminate\Support\Facades\Route;

Route::get('/check', function () {
    $age = 15;
    if ($age < 18) {
        abort(403, 'You are not allowed');
    }
    return 'Access Granted';
});
