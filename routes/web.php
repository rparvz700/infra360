<?php

use App\Http\Controllers\Admin\AssetAssignmentController;
use App\Http\Controllers\Admin\AssetCategoryController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CategoryAttributeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\StockStatusController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\User\TicketController;
use App\Http\Controllers\User\UserAssetController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze / Jetstream)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() || auth()->user()->isTechnician()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Panel  (IT Admin, Super Admin, Technician)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ── Global Search ─────────────────────────────────────────────────────
        Route::prefix('search')->name('search.')->group(function () {
            Route::get('/',       [GlobalSearchController::class, 'index'])->name('index');
            Route::get('/quick',  [GlobalSearchController::class, 'quick'])->name('quick');
        });

        // ── Asset Categories ──────────────────────────────────────────────────
        Route::prefix('asset-categories')->name('asset-categories.')->group(function () {
            Route::get('/',                    [AssetCategoryController::class, 'index'])->name('index');
            Route::get('/create',              [AssetCategoryController::class, 'create'])->name('create');
            Route::post('/',                   [AssetCategoryController::class, 'store'])->name('store');
            Route::get('/{assetCategory}',     [AssetCategoryController::class, 'show'])->name('show');
            Route::get('/{assetCategory}/edit',[AssetCategoryController::class, 'edit'])->name('edit');
            Route::put('/{assetCategory}',     [AssetCategoryController::class, 'update'])->name('update');
            Route::delete('/{assetCategory}',  [AssetCategoryController::class, 'destroy'])->name('destroy');
            Route::post('/reorder',            [AssetCategoryController::class, 'reorder'])->name('reorder');
            // JSON endpoint for asset form dynamic attribute fields
            Route::get('/{assetCategory}/attributes-json', [AssetCategoryController::class, 'attributesJson'])->name('attributes-json');

            // Category Attributes (nested)
            Route::prefix('/{assetCategory}/attributes')->name('attributes.')->group(function () {
                Route::get('/',                   [CategoryAttributeController::class, 'index'])->name('index');
                Route::get('/create',             [CategoryAttributeController::class, 'create'])->name('create');
                Route::post('/',                  [CategoryAttributeController::class, 'store'])->name('store');
                Route::get('/{attribute}/edit',   [CategoryAttributeController::class, 'edit'])->name('edit');
                Route::put('/{attribute}',        [CategoryAttributeController::class, 'update'])->name('update');
                Route::delete('/{attribute}',     [CategoryAttributeController::class, 'destroy'])->name('destroy');
                Route::post('/reorder',           [CategoryAttributeController::class, 'reorder'])->name('reorder');
            });
        });

        // ── Stock Statuses ────────────────────────────────────────────────────
        Route::prefix('stock-statuses')->name('stock-statuses.')->group(function () {
            Route::get('/',                  [StockStatusController::class, 'index'])->name('index');
            Route::get('/create',            [StockStatusController::class, 'create'])->name('create');
            Route::post('/',                 [StockStatusController::class, 'store'])->name('store');
            Route::get('/{stockStatus}/edit',[StockStatusController::class, 'edit'])->name('edit');
            Route::put('/{stockStatus}',     [StockStatusController::class, 'update'])->name('update');
            Route::delete('/{stockStatus}',  [StockStatusController::class, 'destroy'])->name('destroy');
            Route::post('/reorder',          [StockStatusController::class, 'reorder'])->name('reorder');
        });

        // ── Assets ────────────────────────────────────────────────────────────
        Route::prefix('assets')->name('assets.')->group(function () {
            // Standard CRUD
            Route::get('/',               [AssetController::class, 'index'])->name('index');
            Route::get('/create',         [AssetController::class, 'create'])->name('create');
            Route::post('/',              [AssetController::class, 'store'])->name('store');
            Route::get('/{asset}',        [AssetController::class, 'show'])->name('show');
            Route::get('/{asset}/edit',   [AssetController::class, 'edit'])->name('edit');
            Route::put('/{asset}',        [AssetController::class, 'update'])->name('update');
            Route::delete('/{asset}',     [AssetController::class, 'destroy'])->name('destroy');

            // Assignments (nested under asset)
            Route::get('/{asset}/assign',          [AssetAssignmentController::class, 'create'])->name('assign');
            Route::post('/{asset}/assign',         [AssetAssignmentController::class, 'store'])->name('assign.store');
            Route::post('/{asset}/return',         [AssetAssignmentController::class, 'return'])->name('return');
            Route::post('/{asset}/transfer',       [AssetAssignmentController::class, 'transfer'])->name('transfer');
            Route::get('/{asset}/history',         [AssetAssignmentController::class, 'history'])->name('history');
        });

        Route::prefix('assets-operation')->name('assets.operation.')->group(function () {

            // QR Code
            Route::get('/{asset}/qr',     [AssetController::class, 'qrCode'])->name('qr');

            // Bulk Operations
            Route::post('/bulk-delete',   [AssetController::class, 'bulkDelete'])->name('bulk-delete');
            Route::post('/bulk-edit',     [AssetController::class, 'bulkEdit'])->name('bulk-edit');

            // Import / Export
            Route::get('/import',                            [AssetController::class, 'importForm'])->name('import');
            Route::post('/import',                           [AssetController::class, 'import'])->name('import.store');
            Route::get('/import/{importLog}/status',         [AssetController::class, 'importStatus'])->name('import-status');
            Route::get('/import/{importLog}/status/json',    [AssetController::class, 'importStatusJson'])->name('import-status-json');
            Route::get('/import/template',                   [AssetController::class, 'importTemplate'])->name('import-template');
            Route::get('/export',                            [AssetController::class, 'export'])->name('export');

   
        });

        // Bulk assign (standalone — multiple assets to one user)
        Route::post('/assignments/bulk-assign', [AssetAssignmentController::class, 'bulkAssign'])->name('assignments.bulk-assign');

        // ── Vendors ───────────────────────────────────────────────────────────
        Route::resource('vendors', VendorController::class);

        // ── Locations ─────────────────────────────────────────────────────────
        Route::resource('locations', LocationController::class);

        // ── User Management ───────────────────────────────────────────────────
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/',                       [UserManagementController::class, 'index'])->name('index');
            Route::get('/create',                 [UserManagementController::class, 'create'])->name('create');
            Route::post('/',                      [UserManagementController::class, 'store'])->name('store');
            Route::get('/{user}',                 [UserManagementController::class, 'show'])->name('show');
            Route::get('/{user}/edit',            [UserManagementController::class, 'edit'])->name('edit');
            Route::put('/{user}',                 [UserManagementController::class, 'update'])->name('update');
            Route::delete('/{user}',              [UserManagementController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/toggle-active',  [UserManagementController::class, 'toggleActive'])->name('toggle-active');
        });

        // ── Audit Log ─────────────────────────────────────────────────────────
        Route::prefix('audit-log')->name('audit-log.')->group(function () {
            Route::get('/',           [AuditLogController::class, 'index'])->name('index');
            Route::get('/{activity}', [AuditLogController::class, 'show'])->name('show');
        });
    });

/*
|--------------------------------------------------------------------------
| General User Portal
|--------------------------------------------------------------------------
*/
Route::prefix('my')
    ->name('user.')
    ->middleware(['auth', 'verified'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // My assigned assets
        Route::get('/assets',        [UserAssetController::class, 'index'])->name('assets.index');
        Route::get('/assets/{asset}',[UserAssetController::class, 'show'])->name('assets.show');

        // Tickets
        Route::get('/tickets',                [TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create',         [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets',               [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}',       [TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/refresh', [TicketController::class, 'refresh'])->name('tickets.refresh');
    });
