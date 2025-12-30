<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\TransactionController;
use App\Http\Controllers\Web\PosController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products
    Route::resource('products', ProductController::class);
    
    // Transactions
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    
    // POS
    Route::get('pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('pos/add-to-cart', [PosController::class, 'addToCart'])->name('pos.add');
    Route::post('pos/update-cart', [PosController::class, 'updateCart'])->name('pos.update');
    Route::post('pos/remove-cart', [PosController::class, 'removeFromCart'])->name('pos.remove');
    Route::post('pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
});
