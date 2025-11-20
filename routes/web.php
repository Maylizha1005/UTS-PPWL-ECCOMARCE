<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// ✅ Halaman utama untuk user biasa
Route::get('/', function () {
    return view('user.home');
})->middleware('auth')->name('home');

// ✅ Dashboard khusus admin (hanya bisa diakses kalau login sebagai admin)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

// ✅ CRUD Routes (hanya untuk admin)
Route::middleware(['auth', 'admin'])->group(function () {
    // Category Routes
    Route::resource('/category', CategoryController::class);
    
    // Product Routes  
    Route::resource('/products', ProductController::class);
});

// ✅ Halaman profil (bisa diakses oleh user biasa maupun admin)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Route autentikasi Breeze (login, register, logout, dll)
require __DIR__.'/auth.php';