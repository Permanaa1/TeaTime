<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load('branch');
    });
    Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);

    // Owner Routes
    Route::middleware([RoleMiddleware::class . ':owner'])->prefix('owner')->name('owner.')->group(function () {
        Route::get('dashboard/summary', [App\Http\Controllers\Api\Owner\DashboardController::class, 'summary']);
        Route::apiResource('branches', App\Http\Controllers\Api\Owner\BranchController::class);
        Route::apiResource('users', App\Http\Controllers\Api\Owner\UserController::class);
        Route::apiResource('categories', App\Http\Controllers\Api\Owner\CategoryController::class);
        Route::apiResource('products', App\Http\Controllers\Api\Owner\ProductController::class);
        Route::get('transactions', [App\Http\Controllers\Api\Owner\TransactionController::class, 'index']);
        Route::get('transactions/years', [App\Http\Controllers\Api\Owner\TransactionController::class, 'getTransactionYears']);
    });

    // Cashier Routes
    Route::middleware([RoleMiddleware::class . ':cashier'])->prefix('cashier')->name('cashier.')->group(function () {
        Route::get('products', [App\Http\Controllers\Api\Cashier\ProductController::class, 'index']);
        Route::post('transactions', [App\Http\Controllers\Api\Cashier\TransactionController::class, 'store']);
        Route::get('transactions', [App\Http\Controllers\Api\Cashier\TransactionController::class, 'index']);
        Route::get('transactions/years', [App\Http\Controllers\Api\Cashier\TransactionController::class, 'getTransactionYears']);
    });
});
