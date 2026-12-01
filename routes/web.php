<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AuthController;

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

Route::get('/admin', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/admin/categorias', [CategoryController::class, 'index'])
    ->name('admin.categories.index');

Route::get('/admin.marcas', [BrandController::class, 'index'])
    ->name('admin.brands.index');

Route::get('/admin/productos', [AdminProductController::class, 'index'])
    ->name('admin.products.index');

Route::get('/admin/comentarios', [CommentController::class, 'index'])
    ->name('admin.comments.index');

Route::get('/admin/usuarios', [UserController::class, 'index'])
    ->name('admin.users.index');

Route::get('/admin/perfiles', [ProfileController::class, 'index'])
    ->name('admin.profiles.index');

Route::get('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login');

Route::get('/admin/registro', [AuthController::class, 'register'])
    ->name('admin.register');
