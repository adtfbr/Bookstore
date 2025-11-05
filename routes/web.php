<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Import semua Controller kita
use App\Http\Controllers\HomeController; // Kita akan buat ini
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// --- RUTE PUBLIK (Semua orang bisa lihat) ---

// Halaman Home (Welcome)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman About Us (Statis)
Route::get('/about-us', function () {
    return view('about'); // Kita akan buat view 'about.blade.php'
})->name('about');

// Halaman Kontak (Statis)
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Halaman List Buku (Publik)
Route::get('/books', [BookController::class, 'publicIndex'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'publicShow'])->name('books.show');


// --- RUTE USER (Harus Login) ---
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard (Breeze)
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart (Keranjang)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{book}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/update/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Order (Checkout & History)
    Route::post('/checkout', [OrderController::class, 'store'])->name('order.store'); // Proses checkout
    Route::get('/orders', [OrderController::class, 'index'])->name('order.index'); // History pesanan
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('order.show'); // Detail pesanan
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('order.pay'); // Upload bukti bayar
});


// --- RUTE ADMIN (Harus Login & Role 'admin') ---
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard (bisa diarahkan ke books.index)
    Route::get('/dashboard', [BookController::class, 'index'])->name('dashboard');

    // Admin CRUD Kategori
    Route::resource('categories', CategoryController::class);

    // Admin CRUD Buku
    Route::resource('books', BookController::class);

    // Admin lihat pesan Kontak
    Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');

    // Admin kelola Pesanan
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'adminShow'])->name('orders.show');
    Route::patch('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});


// Rute Auth (Breeze)
require __DIR__.'/auth.php';
