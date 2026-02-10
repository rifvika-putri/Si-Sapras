<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;

// 1. HALAMAN BERANDA (Bisa diakses siapa saja)
Route::get('/', function () {
    // Mengambil semua kategori yang memiliki barang
    $categories = \App\Models\Category::with( 'barangs')->get();
    return view('welcome', compact('categories'));
})->name( 'home');

// 2. LOGIKA PENGALIHAN DASHBOARD (Agar peminjam balik ke Beranda)
Route::get('/dashboard', function () {
    // Cek: Jika admin ke dashboard asli, jika user ke beranda
    if (auth()->user()->role === 'admin') {
        return app(DashboardController::class)->index();
    }
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. ROUTE UMUM (User Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. ROUTE KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('barang', BarangController::class);
    Route::resource('users', UserController::class); 
    Route::resource('category', CategoryController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::get('/pengembalian', [PeminjamanController::class, 'pengembalian'])->name('pengembalian.index');
});

require __DIR__.'/auth.php';