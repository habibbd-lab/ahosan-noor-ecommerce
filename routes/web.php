<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PageController;

// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop & Products
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/deals', [ShopController::class, 'deals'])->name('shop.deals');
Route::get('/new-arrivals', [ShopController::class, 'newArrivals'])->name('shop.new-arrivals');
Route::get('/best-sellers', [ShopController::class, 'bestSellers'])->name('shop.best-sellers');

// Categories & Subcategories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/category/{cat_slug}/{sub_slug}', [CategoryController::class, 'subcategory'])->name('category.subcategory');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

// Wishlist & Compare
Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist.index');
Route::get('/compare', [AccountController::class, 'compare'])->name('compare.index');

// Account & Auth UI
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/account', [AccountController::class, 'profile'])->name('account.profile');
Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
Route::get('/account/orders/{id}', [AccountController::class, 'orderDetail'])->name('account.order-detail');

// Information Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/shipping-policy', [PageController::class, 'shipping'])->name('shipping');
Route::get('/return-policy', [PageController::class, 'returnPolicy'])->name('return-policy');
