<?php
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
  Route::get('/profile', [UserController::class, 'profile'])->middleware('auth:sanctum');
    Route::post('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('/login', [UserController::class, 'login']);
    Route::post('/register', [UserController::class, 'register']);
