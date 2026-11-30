<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'home'])
    ->name('home');

Route::get('/productos', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/productos/sin-resultados', [ProductController::class, 'empty'])
    ->name('products.empty');

Route::get('/producto', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/contacto', [ContactController::class, 'index'])
    ->name('contact.index');
