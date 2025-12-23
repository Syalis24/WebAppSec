<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes for BiteBarakah 🍰
|--------------------------------------------------------------------------
*/

// 🌟 Public Routes (NO login required)
Route::get('/', function () {
    return view('home');
});

Route::get('/order', function () {
    return view('order');
});

Route::post('/order-submit', [OrderController::class, 'submit'])
    ->name('order.submit');


// 🔐 Authenticated User Routes (login REQUIRED + idle timeout)
Route::middleware(['auth', 'prevent.back.history'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// 🔐🔐 Admin Routes (login + admin role + idle timeout)
Route::middleware(['auth', 'admin', 'prevent.back.history'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::get('/admin/orders', [AdminController::class, 'viewOrders'])
        ->name('admin.orders');

    Route::get('/admin/download-orders', [AdminController::class, 'downloadPDF'])
        ->name('admin.downloadPDF');
});


// 🌟 Breeze Auth Routes
require __DIR__.'/auth.php';
