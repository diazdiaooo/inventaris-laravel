<?php

use App\Http\Controllers\Api\InventoryApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [InventoryApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [InventoryApiController::class, 'products']);
    Route::post('/products', [InventoryApiController::class, 'storeProduct']);
    Route::put('/products/{id}', [InventoryApiController::class, 'updateProduct']);
    Route::delete('/products/{id}', [InventoryApiController::class, 'destroyProduct']);

    Route::get('/suppliers', [InventoryApiController::class, 'suppliers']);
    Route::post('/suppliers', [InventoryApiController::class, 'storeSupplier']);

    Route::get('/transactions', [InventoryApiController::class, 'transactions']);
    Route::post('/transactions', [InventoryApiController::class, 'storeTransaction']);

    Route::put('/profile/password', [InventoryApiController::class, 'updatePassword']);
    Route::get('/reports/pdf', [InventoryApiController::class, 'downloadReportPdf']);

    Route::post('/logout', [InventoryApiController::class, 'logout']);
});