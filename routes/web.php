<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sobre', [AboutController::class, 'index'])->name('about');
Route::get('/servicos', [ServiceController::class, 'index'])->name('services');

// Products
Route::get('/produtos', [FrontendProductController::class, 'index'])->name('products.index');
Route::get('/produtos/{slug}', [FrontendProductController::class, 'show'])->name('products.show');

// Cart
Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrinho/adicionar', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrinho/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrinho/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/carrinho', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/carrinho/finalizar', [CartController::class, 'checkout'])->name('cart.checkout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Products
        Route::resource('products', AdminProductController::class)->except(['show']);

        // Categories
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Suppliers
        Route::resource('suppliers', SupplierController::class)->except(['show']);
    });
});

// Dentro do grupo admin (assumindo que você já tem middleware auth)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // ... outras rotas admin
    
    Route::resource('services', AdminServiceController::class);
    Route::post('services/reorder', [AdminServiceController::class, 'reorder'])
        ->name('services.reorder');
});

Route::get('/servicos', [App\Http\Controllers\Frontend\ServiceController::class, 'index'])->name('services');