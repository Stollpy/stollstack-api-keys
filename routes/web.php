<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use StollStack\Feature\ApiKeys\ApiKeysFeature;
use StollStack\Feature\ApiKeys\Http\Controllers\ApiKeyController;

Route::middleware(ApiKeysFeature::getMiddleware())->group(function () {
    Route::prefix('api-keys')->name('api-keys.')->group(function () {
        Route::get('/', [ApiKeyController::class, 'index'])->name('index');
        Route::get('/create', [ApiKeyController::class, 'create'])->name('create');
        Route::post('/', [ApiKeyController::class, 'store'])->name('store');
        Route::get('/{apiKey}/edit', [ApiKeyController::class, 'edit'])->name('edit')->middleware('resource.team');
        Route::put('/{apiKey}', [ApiKeyController::class, 'update'])->name('update')->middleware('resource.team');
        Route::delete('/{apiKey}', [ApiKeyController::class, 'destroy'])->name('destroy')->middleware('resource.team');
    });
});
