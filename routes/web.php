<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/**
 * Ruta de bienvenida - Redirige al listado de productos
 */
Route::get('/', function () {
    return redirect()->route('products.index');
});

/**
 * Rutas CRUD para gestionar productos
 * Genera automáticamente: index, create, store, show, edit, update, destroy
 */
Route::resource('products', ProductController::class);
