<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\DashboardController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/user', function () {
        return auth()->user();
    });

    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/stock', [StockController::class, 'store']);
    Route::get('/warehouses/{id}/report', [WarehouseController::class, 'report']);
    Route::get('/dashboard/report', [DashboardController::class, 'report']);
});

