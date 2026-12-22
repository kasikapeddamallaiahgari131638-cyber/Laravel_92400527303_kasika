<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductApiController;

Route::get('/products', [ProductApiController::class, 'index']);
