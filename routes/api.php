<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;


Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);



Route::middleware('auth:sanctum')->group(function () {
Route::apiResource('favorites', FavoriteController::class)->except(['update']);
 Route::middleware('role:admin')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    });

});

Route::prefix("user")->group(function () {
    require __DIR__ . "/authApi.php";
});
