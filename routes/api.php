<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

// Categories Routes
Route::prefix('categories')->apiResource('categories', CategoryController::class)->middleware('auth:sanctum');

// Expenses Routes
Route::prefix('expenses')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/categories', [ExpenseController::class, 'totalByCategory']);
    Route::get('/summary', [ExpenseController::class, 'summary']);
    Route::get('/summary/{year}', [ExpenseController::class, 'monthlyReport']);
    Route::get('/', [ExpenseController::class, 'index']);
    Route::post('/', [ExpenseController::class, 'store']);
    Route::get('/{expense}', [ExpenseController::class, 'show']);
    Route::patch('/{expense}', [ExpenseController::class, 'update']);
    Route::delete('/{expense}', [ExpenseController::class, 'destroy']);
});
