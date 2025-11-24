<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminVendorController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\VendorProductController;
use App\Http\Controllers\Vendor\VendorOrderController;
use App\Http\Controllers\Vendor\VendorProfileController;
use App\Http\Controllers\Auth\VendorRegisterController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Customer\CustomerWishlistController;
use App\Http\Controllers\Customer\CustomerCartController;
use App\Http\Controllers\Customer\CustomerReviewController;
use Illuminate\Support\Facades\Route;



Route::get('/', fn() => view('welcome'));

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// ================= ADMIN =================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Category Management
        Route::resource('categories', AdminCategoryController::class);

        // Vendor Management
        Route::get('/vendors', [AdminVendorController::class, 'index'])->name('vendors.index');
        Route::get('/admin/vendors', [AdminVendorController::class, 'index'])->name('admin.vendors.index');
        Route::patch('/vendors/{vendor}/approve', [AdminVendorController::class, 'approve'])->name('vendors.approve');
        Route::post('/vendors/{id}/reject', [AdminVendorController::class, 'reject'])->name('admin.vendors.reject');
        Route::delete('/vendors/{id}', [AdminVendorController::class, 'destroy'])->name('vendors.destroy');

        // Product Management
        Route::resource('products', AdminProductController::class);
    });

// ================= VENDOR =================
Route::middleware(['auth', 'role:vendor,admin'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {

        Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');

        // Products
        Route::resource('products', VendorProductController::class);

        // Orders
        Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');

        // Profile
        Route::get('/profile', [VendorProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/create', [VendorProfileController::class, 'create'])->name('profile.create');
        Route::post('/profile', [VendorProfileController::class, 'store'])->name('profile.store');
        Route::get('/profile/edit', [VendorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [VendorProfileController::class, 'update'])->name('profile.update');

        // Pending Verification
        Route::get('/vendor/pending', [App\Http\Controllers\Auth\PendingVerificationController::class, 'index'])
            ->name('vendor.pending');
    });

// ================= CUSTOMER =================
Route::middleware(['auth', 'role:customer,admin,vendor'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Orders
        Route::get('/orders', [CustomerOrderController::class, 'orderHistory'])->name('orders.index');
        Route::get('/orders/{id}', [CustomerOrderController::class, 'showOrder'])->name('orders.show');
        Route::post('/order/checkout/{productId}', [CustomerOrderController::class, 'checkoutNow'])->name('orders.checkout');
        Route::get('/checkout', [CustomerOrderController::class, 'checkoutPage'])->name('checkout.page');
        Route::post('/order/process', [CustomerOrderController::class, 'processOrder'])->name('orders.process');
        Route::delete('/orders/{order}', [CustomerOrderController::class, 'destroy'])->name('orders.destroy');

        // Profile
        Route::get('/profile', [CustomerProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/create', [CustomerProfileController::class, 'create'])->name('profile.create');
        Route::post('/profile/store', [CustomerProfileController::class, 'store'])->name('profile.store');
        Route::get('/profile/edit', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [CustomerProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile/delete', [CustomerProfileController::class, 'destroy'])->name('profile.delete');
        Route::get('/password/change', [CustomerProfileController::class, 'showChangePasswordForm'])->name('password.change');
        Route::post('/password/change', [CustomerProfileController::class, 'updatePassword'])->name('password.update');

        // Reviews
        Route::get('/product/{id}/review', [CustomerReviewController::class, 'create'])
            ->name('review.form');
        Route::post('/review/{product}', [CustomerReviewController::class, 'store'])
            ->name('review');
        Route::post('/review/{productId}', [CustomerReviewController::class, 'rateProduct'])
            ->name('review.store');

        // Cart
        Route::get('/cart', [CustomerCartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{productId}', [CustomerCartController::class, 'store'])->name('cart.store');
        Route::delete('/cart/remove/{productId}', [CustomerCartController::class, 'remove'])->name('cart.remove');
        Route::post('/cart/checkout', [CustomerCartController::class, 'checkoutCart'])->name('cart.checkout');
        Route::patch('/cart/update/{productId}', [CustomerCartController::class, 'updateQuantity'])->name('cart.update');

        // Products
        Route::get('/products/recommended', [CustomerProductController::class, 'recommendedProducts'])->name('product.recommended');
        Route::get('/products/{id}', [CustomerProductController::class, 'show'])->name('products.show');

        // Wishlist
        Route::get('/wishlist', [CustomerWishlistController::class, 'wishlistIndex'])->name('wishlist.index');
        Route::post('/wishlist/add/{productId}', [CustomerWishlistController::class, 'storeWishlist'])->name('wishlist.store');
        Route::delete('/wishlist/remove/{productId}', [CustomerWishlistController::class, 'destroyWishlist'])->name('wishlist.destroy');
    });

// ================= VENDOR REGISTER =================
Route::get('/vendor/register', [VendorRegisterController::class, 'showForm'])->name('vendor.register');
Route::post('/vendor/register', [VendorRegisterController::class, 'register'])->name('vendor.register.store');

// Pending vendor (auth middleware)
Route::get('/vendor/pending', [App\Http\Controllers\Auth\PendingVerificationController::class, 'index'])
    ->name('vendor.pending')
    ->middleware('auth');

