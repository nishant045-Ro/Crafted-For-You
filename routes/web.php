<?php

use App\Http\Controllers\Admin\ArtisanController as AdminArtisanController;
use App\Http\Controllers\Admin\BoxSizeController as AdminBoxSizeController;
use App\Http\Controllers\Admin\BoxStyleController as AdminBoxStyleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PersonalizationOptionController as AdminPersonalizationController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GiftBoxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', function (Request $request) {
        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('orders.index');
    })->middleware('auth')->name('dashboard');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/artisans', [ArtisanController::class, 'index'])->name('artisans.index');
Route::get('/artisans/{artisan}', [ArtisanController::class, 'show'])->name('artisans.show');
Route::get('/gift-box-builder', [GiftBoxController::class, 'create'])->name('giftbox.create');
Route::post('/gift-box-builder', [GiftBoxController::class, 'store'])->name('giftbox.store');

/*
|--------------------------------------------------------------------------
| Cart (works for guests and logged-in customers)
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/products/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Customer area
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/my-orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.default');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::post('products/{product}/toggle', [AdminProductController::class, 'toggle'])->name('products.toggle');
    Route::post('products/{product}/feature', [AdminProductController::class, 'feature'])->name('products.feature');
    Route::post('products/restore/{id}', [AdminProductController::class, 'restore'])->name('products.restore');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::post('categories/{category}/toggle', [AdminCategoryController::class, 'toggle'])->name('categories.toggle');

    Route::resource('box-sizes', AdminBoxSizeController::class)->except(['show']);
    Route::post('box-sizes/{box_size}/toggle', [AdminBoxSizeController::class, 'toggle'])->name('box-sizes.toggle');

    Route::resource('box-styles', AdminBoxStyleController::class)->except(['show']);
    Route::post('box-styles/{box_style}/toggle', [AdminBoxStyleController::class, 'toggle'])->name('box-styles.toggle');

    Route::resource('personalizations', AdminPersonalizationController::class)
        ->except(['show'])
        ->parameters(['personalizations' => 'personalization_option']);
    Route::post('personalizations/{personalization_option}/toggle', [AdminPersonalizationController::class, 'toggle'])->name('personalizations.toggle');

    Route::resource('artisans', AdminArtisanController::class)->except(['show']);
    Route::post('artisans/{artisan}/verify', [AdminArtisanController::class, 'toggleVerification'])->name('artisans.verify');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});

require __DIR__.'/auth.php';
