<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // <--- Agrega esto arriba del todo
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



// Ruta protegida (solo si estás logueado puedes verla)
Route::middleware(['auth'])->group(function () {
    Route::get('/menu', [ProductController::class, 'index'])->name('products.index');
    Route::get('/ventas', [OrderController::class, 'index'])->name('orders.create');
    Route::post('/ventas/guardar', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/historial', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/ordenes/{id}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/productos/crear', [ProductController::class, 'create'])->name('products.create');
    Route::post('/productos', [ProductController::class, 'store'])->name('products.store');
    Route::get('/productos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/productos/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/productos/{product}', [ProductController::class, 'destroy'])->name('products.destroy');


    Route::get('/ordenes/{id}/editar', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/ordenes/{id}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/ordenes/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');


    Route::get('/categorias', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categorias/crear', [App\Http\Controllers\CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categorias', [App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categorias/{id}/editar', [App\Http\Controllers\CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categorias/{id}', [App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorias/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/ordenes/mesa/{id}/detalles', [OrderController::class, 'getOrderDetails']);
});

