<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use Illuminate\Support\Facades\Route;

// --- Firebase Auth ---
Route::post('/auth/firebase', [FirebaseAuthController::class, 'authenticate'])->name('auth.firebase');

// --- Storefront (public) ---
Route::view('/', 'livewire.store.home')->name('home');
Route::get('/produk', \App\Livewire\Store\ProductCatalog::class)->name('products.index');
Route::get('/produk/{slug}', \App\Livewire\Store\ProductDetail::class)->name('products.show');

// --- Storefront (auth required) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/keranjang', \App\Livewire\Store\Cart::class)->name('cart');
    Route::get('/checkout', \App\Livewire\Store\Checkout::class)->name('checkout');
    Route::get('/pesanan', \App\Livewire\Store\OrderHistory::class)->name('orders');
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// --- Admin ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/produk', \App\Livewire\Admin\Products\ProductIndex::class)->name('products.index');
    Route::get('/produk/buat', \App\Livewire\Admin\Products\ProductForm::class)->name('products.create');
    Route::get('/produk/{productId}/edit', \App\Livewire\Admin\Products\ProductForm::class)->name('products.edit');
    Route::get('/kategori', \App\Livewire\Admin\Categories\CategoryIndex::class)->name('categories.index');
    Route::get('/pesanan', \App\Livewire\Admin\Orders\OrderIndex::class)->name('orders.index');
    Route::get('/chatbot', \App\Livewire\Admin\ChatbotMonitor::class)->name('chatbot');
    Route::get('/eksperimen', \App\Livewire\Admin\ExperimentDashboard::class)->name('experiment');
});

require __DIR__.'/settings.php';
