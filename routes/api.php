<?php

use App\Http\Controllers\api\ClientsContoller;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProjectsController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// public
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// private
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/dashboard', DashboardController::class);
    Route::get('/projects', [ProjectsController::class, 'index']);
    Route::get('/clients', [ClientsContoller::class, 'index']);

    Route::post('/projects', [ProjectsController::class, 'store']);
});
