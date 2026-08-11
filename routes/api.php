<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TaskMiddleware;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});



Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/tasks', TaskController::class) -> only (['index', 'store']);

    Route::middleware(TaskMiddleware::class)->group(function () {
        Route::apiResource('/tasks', TaskController::class) -> except (['index', 'store']);
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});