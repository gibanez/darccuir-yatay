<?php

use App\Http\Controllers\CategoryDetailController;
use App\Http\Controllers\CategoryFormController;
use App\Http\Controllers\CategoryListController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {

    // Productos
    Route::get('', function() {
        return view('admin.dashboard');
    });

    Route::get('producto', function() {
        return view('admin.product.list');
    });

    Route::prefix('categoria')->name('categoria.')->group(function () {
        Route::get('', CategoryListController::class)->name('list');
        Route::get('detalle/{id}', CategoryDetailController::class)->name('detail');
        Route::get('editar/{id}', CategoryFormController::class)->name('edit');
        Route::get('agregar', CategoryFormController::class)->name('add');
    });
});
