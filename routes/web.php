<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/master-category', function () {
    return view('MasterCategory');
})->middleware(['auth', 'verified'])->name('master.category'); 
Route::get('/master-item', function () {
    return view('MasterItem');
})->middleware(['auth', 'verified'])->name('master.item');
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
