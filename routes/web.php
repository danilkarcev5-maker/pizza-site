<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/register', [AuthController::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::post('/admin/category', [AdminController::class, 'storeCategory'])->name('admin.category.store');
Route::put('/admin/category/{category}', [AdminController::class, 'updateCategory'])->name('admin.category.update');
Route::delete('/admin/category/{category}', [AdminController::class, 'destroyCategory'])->name('admin.category.destroy');
Route::post('/admin/product', [AdminController::class, 'storeProduct'])->name('admin.product.store');
Route::put('/admin/product/{product}', [AdminController::class, 'updateProduct'])->name('admin.product.update');
Route::delete('/admin/product/{product}', [AdminController::class, 'destroyProduct'])->name('admin.product.destroy');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product}/cart', [ProductController::class, 'addToCart'])->name('products.cart');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

Route::get('/search', [SearchController::class, 'search'])->name('search');