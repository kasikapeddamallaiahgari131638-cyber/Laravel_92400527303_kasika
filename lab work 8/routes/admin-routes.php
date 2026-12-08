<?php

use Illuminate\\Support\\Facades\\Route;

// Add this route to routes/web.php, or copy the route definition there.
// The "auth" middleware requires login; "admin" checks the user's role.
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');
