<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProveedorController;

Route::get('/', function () {
    return view('layout');
});

// Rutas para categorías
Route::resource('/categories', CategoriaController::class)
    ->parameters(['categories' => 'category']);

// Rutas para Proveedores
Route::resource('/proveedores', ProveedorController::class)
    ->parameters(['proveedores' => 'proveedor']);

// Rutas para productos
Route::resource('/products', ProductoController::class)
    ->parameters(['products' => 'product']);

// Rutas para Almacenes
Route::resource('/almacenes', AlmacenController::class)
    ->parameters(['almacenes' => 'category']);

// Rutas para eliminar categoría y producto desde Almacenes
Route::delete('almacenes/category/{category}', [AlmacenController::class, 'destroyCategory'])
    ->name('almacenes.destroyCategory');

Route::delete('almacenes/product/{product}', [AlmacenController::class, 'destroyProduct'])
    ->name('almacenes.destroyProduct');

// Ruta para mostrar el perfil del usuario simulado
Route::get('/perfiles/{usuario}', [UsuarioController::class, 'show'])
    ->name('perfiles.vista');