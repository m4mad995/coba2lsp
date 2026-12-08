<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\DashboardController;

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

Route::get('/master-transaction', function () {
    return view('MasterTransaction');
})->middleware(['auth', 'verified'])->name('master.transaction');

Route::get('/shopping-cart', function () {
    return view('ShoppingCart');
})->middleware(['auth', 'verified'])->name('shopping.cart');

Route::get('/StrukPage', function () {
    return view('StrukPage');
})->middleware(['auth', 'verified'])->name('StrukPage');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
