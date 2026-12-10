<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShoppingCartController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    

    Route::resource('items', ItemController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    
});

Route::get('/master-transaction', [TransactionController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('master.transaction');

Route::get('/shopping-cart', [ShoppingCartController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('shopping.cart');

Route::get('/Struk/{transaction}', [TransactionController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('StrukPage');

Route::post('/checkout', [TransactionController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('checkout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
