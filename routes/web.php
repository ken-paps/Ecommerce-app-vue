<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('contact')->controller(ContactController::class)->group(function () {
    Route::get('/', 'index')->name('contact.index');
    Route::post('/', 'submit')->name('contact.submit');
});

Route::prefix('categories')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index')->name('categories');
    Route::get('/{category}', 'categories');
});

Route::get('/brands', [BrandController::class, 'index'])->name('brands');

Route::prefix('blogs')->controller(BlogController::class)->group(function () {
    Route::get('/', 'index')->name('blogs');
    Route::get('/{blog}', 'blogDetails');
});

Route::prefix('products')->controller(ProductController::class)->group(function () {
    Route::get('/', 'index')->name('products');
    Route::get('/{product}', 'productDetails');
});

Route::prefix('cart')->controller(CartController::class)->group(function () {
    Route::get('', 'index')->name('cart');
    Route::get('/confirmOrder', 'confirm')->name('confirm');
    Route::post('/product', 'store')->name('cart.store');
    Route::put('/update', 'update')->name('cart.update');
    Route::delete('/{product}/delete', 'delete')->name('cart.delete');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('profile')->controller(ProfileController::class)->group(function () {
        Route::get('/', 'edit')->name('profile.edit');
        Route::patch('/', 'update')->name('profile.update');
        Route::delete('/', 'destroy')->name('profile.destroy');
    });

    Route::prefix('orders')->controller(OrderController::class)->group(function () {
        Route::get('/', 'index')->name('orders');
        Route::get('/{order}', 'orderDetails');
        Route::post('/', 'writeReview')->name('review.post');
        Route::put('/', 'updateReview')->name('review.update');
    });

    Route::prefix('checkout')->controller(CheckoutController::class)->group(function () {
        Route::post('/order', 'store')->name('checkout.store');
        Route::get('/success', 'success')->name('checkout.success');
        Route::get('/cancel', 'cancel')->name('checkout.cancel');
    });
});

require __DIR__ . '/auth.php';
