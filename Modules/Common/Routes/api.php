<?php

use Illuminate\Support\Facades\Route;
use Modules\Common\Http\Controllers\Api\TemporaryFileController;
use Modules\Common\Http\Controllers\Api\BranchOfficeController;
use Modules\Common\Http\Controllers\Api\CatalogueController;
use Modules\Common\Http\Controllers\Api\PostalCodeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1/common')->middleware('auth:api')->group(function () {
    Route::prefix('/temporaryFiles')->group(function () {
        Route::post('/uploads', [TemporaryFileController::class, 'store'])
            ->name('common.temporaryFiles.store');
        Route::post('/uploadMultiple', [TemporaryFileController::class, 'uploadMultiple'])
            ->name('common.temporaryFiles.store');
        Route::get('/{id}', [TemporaryFileController::class, 'show'])
            ->name('common.temporaryFiles.show');
        Route::delete('/{id}', [TemporaryFileController::class, 'destroy'])
            ->name('common.temporaryFiles.destroy');
    });

    Route::prefix('/postalCode/ubications')->group(function () {
        Route::post('/', [PostalCodeController::class, 'ubications'])
            ->name('common.postal_code.ubications');
    });

    Route::prefix('/branchOffices')->group(function () {
        Route::get('/', [BranchOfficeController::class, 'index'])
            ->middleware('permission:common.branchOffices.read')
            ->name('common.branchOffices.index');
        Route::get('/filter/all', [BranchOfficeController::class, 'filter'])
            ->middleware('permission:common.branchOffices.read')
            ->name('common.branchOffices.filter');
        Route::post('/', [BranchOfficeController::class, 'store'])
            ->middleware('permission:common.branchOffices.create')
            ->name('common.branchOffices.store');
        Route::get('/{id}', [BranchOfficeController::class, 'show'])
            ->middleware('permission:common.branchOffices.read')
            ->name('common.branchOffices.show');
        Route::put('/{id}', [BranchOfficeController::class, 'update'])
            ->middleware('permission:common.branchOffices.update')
            ->name('common.branchOffices.update');
        Route::delete('/{id}', [BranchOfficeController::class, 'destroy'])
            ->middleware('permission:common.branchOffices.destroy')
            ->name('common.branchOffices.destroy');
    });

    Route::prefix('/catalogs')->group(function () {
        Route::get('/', [CatalogueController::class, 'index'])
            ->middleware('permission:product.products.read')
            ->name('common.catalogs.index');
        Route::get('/filter/all', [CatalogueController::class, 'filter'])
            ->middleware('permission:product.products.read')
            ->name('common.catalogs.filter');
        Route::post('/', [CatalogueController::class, 'store'])
            ->middleware('permission:product.products.create')
            ->name('common.catalogs.store');
        Route::get('/{id}', [CatalogueController::class, 'show'])
            ->middleware('permission:product.products.read')
            ->name('common.catalogs.show');
        Route::put('/{id}', [CatalogueController::class, 'update'])
            ->middleware('permission:product.products.update')
            ->name('common.catalogs.update');
        Route::delete('/{id}', [CatalogueController::class, 'destroy'])
            ->middleware('permission:product.products.destroy')
            ->name('common.catalogs.destroy');
    });
});
