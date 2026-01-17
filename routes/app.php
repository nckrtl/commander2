<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataProviderEndpointFetchController;
use App\Http\Controllers\ResourceEditController;
use App\Http\Controllers\ResourceListController;
use App\Http\Controllers\ResourceShowController;
use App\Http\Controllers\ResourceTemplateCreateController;
use App\Http\Controllers\ResourceTemplateEditController;
use App\Http\Controllers\ResourceTemplateListController;
use App\Http\Controllers\ResourceTemplateStoreController;
use App\Http\Controllers\ResourceTemplateUpdateController;
use App\Http\Controllers\ResourceUpdateController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', DashboardController::class)->name('dashboard');

// Route group for resources
Route::group(['prefix' => 'resources'], function () {
    Route::group(['prefix' => 'templates'], function () {
        Route::get('', ResourceTemplateListController::class)->name('resources.templates.list');
        Route::post('', ResourceTemplateStoreController::class)->name('resources.templates.store');
        Route::get('/create', ResourceTemplateCreateController::class)->name('resources.templates.create');
        Route::put('/{resourceTemplate}', ResourceTemplateUpdateController::class)->name('resources.templates.update');
        Route::get('/{resourceTemplate}/edit', ResourceTemplateEditController::class)->name('resources.templates.edit');
    });

    Route::get('', ResourceListController::class)->name('resources.list');
    Route::get('/{resource}', ResourceShowController::class)->name('resources.show');
    Route::put('/{resource}', ResourceUpdateController::class)->name('resources.update');
    Route::get('/{resource}/edit', ResourceEditController::class)->name('resources.edit');

});

Route::get('/select-test', function () {
    return inertia('App/SelectTest');
})->name('select-test');

Route::post('/data-provider/enpoint/fetch', DataProviderEndpointFetchController::class)->name('data_provider.endpoint.fetch');
