<?php

use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\SmartListController;
use App\Http\Controllers\User\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/stripe/webhook', [\App\Http\Controllers\StripeController::class, 'webhook'])->name('stripe.webhook');
Route::post('/orders/{order}/pay', [\App\Http\Controllers\StripeController::class, 'retry'])->middleware(['auth', 'can:place-orders', 'throttle:5,1'])->name('orders.pay');
Route::get('/browse', [ProductController::class, 'index'])->name('browse');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{category:slug}', [ProductController::class, 'category'])->name('category.show');
Route::get('/products', [ProductController::class, 'search'])->name('products');
Route::get('/product/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('product');
Route::get('/recommendations', [HomeController::class, 'recommendations'])->name('recommendations');

Route::post('/smart-list', [SmartListController::class, 'store'])->middleware(['auth', 'throttle:10,1'])->name('smart-list');
Route::get('/results/{id?}', [SmartListController::class, 'results'])->whereNumber('id')->name('results');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/support-chat', [\App\Http\Controllers\SupportChatController::class, 'customer'])->middleware('auth')->name('support-chat');
Route::post('/support-chat', [\App\Http\Controllers\SupportChatController::class, 'customer'])->middleware(['auth', 'throttle:30,1']);
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::view('/privacy', 'shared.privacy')->name('privacy');
Route::view('/terms', 'shared.terms')->name('terms');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Cart & checkout
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'can:place-orders'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/items/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/confirmation', [CheckoutController::class, 'confirmation'])->name('confirmation');
});

/*
|--------------------------------------------------------------------------
| Customer account
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/history', [DashboardController::class, 'history'])->name('history');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id')->name('orders.details');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::post('/smart-lists/{list}/choose', [SmartListController::class, 'choose'])->middleware('can:place-orders')->name('smart-list.choose');

    Route::view('/profile', 'shared.profile', ['role' => 'customer'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');

    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

// Both entry points use session cookies and CSRF protection for the Blade dashboard.
Route::prefix('admin')->name('admin.')->group(__DIR__.'/admin-pages.php');
Route::prefix('api/admin')->name('api.admin.')->group(__DIR__.'/admin.php');
