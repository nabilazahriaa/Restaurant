<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

// Redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Auth routes (sudah login)
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin only
    Route::middleware('resto:admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('menus', MenuController::class)->except(['index', 'show']);
        Route::resource('users', UserController::class);
    });

    // Semua user yang sudah login
    Route::middleware('resto')->group(function () {
        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
        Route::get('/pesanan-saya', [OrderController::class, 'pesananSaya'])->name('pesanan.saya');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('auth.dashboard');
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/change-password', [ProfileController::class, 'changePasswordForm'])->name('profile.change-password');
        Route::put('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.update-password');
        Route::resource('orders', OrderController::class);
    });

});