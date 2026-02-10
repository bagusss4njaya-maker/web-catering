<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;

/* ======================
   AUTH
====================== */
Route::get('/', function () {
    return redirect()->route('dashboard');
});
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ======================
   USER ROUTES
====================== */
Route::get('/dashboard', [OrderController::class, 'dashboard'])->name('dashboard');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // USER orders

// Protected User Actions
Route::middleware(['auth'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

Route::get('/menu', function() {
    $menus = \App\Models\Menu::all();
    return view('user.menu', compact('menus'));
});
Route::get('/reports', [ReviewController::class, 'index'])->name('reports.index');

/* ======================
   ADMIN ROUTES
====================== */
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});
Route::get('/admin/dashboard', [OrderController::class, 'adminDashboardMain'])->name('admin.dashboard'); // ringkasan
Route::get('/admin/pesanan', [OrderController::class, 'adminDashboard'])->name('admin.pesanan'); // tabel semua orders
Route::post('/admin/pesanan/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.pesanan.status');
Route::delete('/admin/pesanan/{id}', [OrderController::class, 'destroy'])->name('admin.pesanan.destroy');

Route::resource('/admin/users', UserController::class)->names('admin.users');
Route::resource('/admin/menus', \App\Http\Controllers\MenuController::class)->names('admin.menus');
Route::get('/admin/reports', [ReviewController::class, 'adminIndex'])->name('admin.reports');
Route::delete('/admin/reports/{id}', [ReviewController::class, 'adminDestroy'])->name('admin.reports.destroy');

