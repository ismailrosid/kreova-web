<?php

use App\Http\Controllers\Api\AdminContentController;
use App\Http\Controllers\Api\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public Content API (consumed by Vue frontend)
    Route::get('/home', [PublicContentController::class, 'home']);
    Route::get('/navigation', [PublicContentController::class, 'navigation']);
    Route::get('/services', [PublicContentController::class, 'services']);
    Route::get('/portfolio', [PublicContentController::class, 'portfolio']);
    Route::get('/site-settings', [PublicContentController::class, 'siteSettings']);

    // Admin CRUD API
    Route::prefix('admin')->group(function () {
        Route::post('/services', [AdminContentController::class, 'storeService']);
        Route::put('/services/{id}', [AdminContentController::class, 'updateService']);
        Route::delete('/services/{id}', [AdminContentController::class, 'destroyService']);

        Route::post('/portfolio', [AdminContentController::class, 'storePortfolio']);
        Route::delete('/portfolio/{id}', [AdminContentController::class, 'destroyPortfolio']);

        Route::put('/site-settings', [AdminContentController::class, 'updateSiteSettings']);
    });
});
