<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return response()->json([
        'status' => false,
        'message' => 'Akses ditolak, Anda harus login terlebih dahulu',
    ], 401);
})->name('login');

Route::get('products', [ProductController::class, 'index'])->middleware('auth:sanctum', 'ability:product-list');
Route::post('registerUser', [AuthController::class, 'registerUser']);
Route::post('loginUser', [AuthController::class, 'loginUser']);
Route::post('products', [ProductController::class, 'store'])->middleware('auth:sanctum', 'ability:product-store');