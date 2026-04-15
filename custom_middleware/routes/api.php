<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\ApiAuth;
use App\Http\Middleware\RoleMiddleware;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware([ApiAuth::class])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
});

Route::middleware([ApiAuth::class, RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin', function () {
        return response()->json(['message' => 'Admin only']);
    });
});
