<?php

use App\Http\Controllers\Api\AssetApiController;
use App\Http\Controllers\Api\TicketApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
| All routes protected by Sanctum token auth.
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // ── Assets ────────────────────────────────────────────────────────────────
    Route::prefix('assets')->name('api.assets.')->group(function () {
        Route::get('/',    [AssetApiController::class, 'index'])->name('index');
        Route::get('/{asset}', [AssetApiController::class, 'show'])->name('show');
    });

    // Assets assigned to a specific user
    Route::get('/users/{user}/assets', [AssetApiController::class, 'userAssets'])->name('api.users.assets');

    // ── Tickets (proxy to/from external system) ───────────────────────────────
    Route::prefix('tickets')->name('api.tickets.')->group(function () {
        Route::post('/',     [TicketApiController::class, 'store'])->name('store');
        Route::get('/{id}',  [TicketApiController::class, 'show'])->name('show');
    });
});
