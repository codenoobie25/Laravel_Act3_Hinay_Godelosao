<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Rice_Menu_controller;
use App\Http\Controllers\Order_Rice_Controller;
use App\Http\Controllers\Payment_controller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/rice', [Rice_Menu_controller::class, 'index'])->name('rice_menu.index');
    Route::get('/order-rice', [Order_Rice_Controller::class, 'index'])->name('order_rice.index');
    Route::get('/payment', [Payment_controller::class, 'index'])->name('payment.index');
});
require __DIR__ . '/auth.php';
