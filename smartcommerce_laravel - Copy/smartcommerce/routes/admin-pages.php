<?php

use App\Http\Controllers\Admin\AdminActivityController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/login', fn () => view('admin.login'))->middleware('guest')->name('login');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers');
    Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews');
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages');
    Route::get('/support-chat/{customer?}', [\App\Http\Controllers\SupportChatController::class, 'admin'])->whereNumber('customer')->name('support-chat');
    Route::post('/support-chat/{customer}', [\App\Http\Controllers\SupportChatController::class, 'admin'])->whereNumber('customer')->middleware('throttle:60,1');
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings');
    Route::get('/notifications', [AdminActivityController::class, 'index'])->name('notifications');
    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
});
