<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Middleware\RoleMiddleware;

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Client dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ================= Client Routes =================

// Browse stores
Route::get('/stores', function () {
    $stores = \App\Models\Store::all();
    return view('client.stores.index', compact('stores'));
})->name('client.stores.index');

// Browse categories inside a store
Route::get('/stores/{store}/categories', function ($storeId) {
    $store = \App\Models\Store::findOrFail($storeId);
    $categories = $store->categories;
    return view('client.categories.index', compact('store', 'categories'));
})->name('client.categories.index');

// Browse products inside a category
Route::get('/categories/{category}/products', function ($categoryId) {
    $category = \App\Models\Category::findOrFail($categoryId);
    $products = $category->products;
    return view('client.products.index', compact('category', 'products'));
})->name('client.products.index');

// Show product details
Route::get('/products/{product}', function ($productId) {
    $product = \App\Models\Product::findOrFail($productId);
    return view('client.products.show', compact('product'));
})->name('client.products.show');

// Cart
Route::post('/cart/add', [CartController::class, 'add'])->name('client.cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('client.cart.remove');
Route::get('/cart', [CartController::class, 'index'])->name('client.cart.index');

// Checkout
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

// ================= Owner/Admin Routes =================
Route::middleware([RoleMiddleware::class])->prefix('owner')->group(function () {

    // Stores
    Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');
    Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
    Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');
    Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
    Route::delete('/stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');

    // Categories
    Route::get('/stores/{store}/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/stores/{store}/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::get('/stores/{store}/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/stores/{store}/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/stores/{store}/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/stores/{store}/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Products
    Route::get('/categories/{category}/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/categories/{category}/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::get('/categories/{category}/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/categories/{category}/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/categories/{category}/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/categories/{category}/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});
