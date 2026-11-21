<?php

use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Middleware\CustomerApiAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('customer')->name('api.customer.')->group(function (): void {
    Route::post('/register', [CustomerApiController::class, 'register']);
    Route::post('/login', [CustomerApiController::class, 'login']);

    Route::middleware(CustomerApiAuth::class)->group(function (): void {
        Route::post('/logout', [CustomerApiController::class, 'logout']);
        Route::put('/password', [CustomerApiController::class, 'changePassword']);
        Route::get('/menus', [CustomerApiController::class, 'menus']);
        Route::post('/orders', [CustomerApiController::class, 'storeOrder']);
        Route::get('/orders', [CustomerApiController::class, 'orders']);
        Route::get('/orders/{order}', [CustomerApiController::class, 'showOrder']);
    });
});