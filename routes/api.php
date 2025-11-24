<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\UserController;
use App\Http\Controllers\api\ProductController;

// Login
Route::post('login', [UserController::class, 'login']);

// User (protected)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Produk
Route::get('/produk', [ProductController::class, 'ShowAll']);
Route::get('/products', [ProductController::class, 'ShowAll']);
