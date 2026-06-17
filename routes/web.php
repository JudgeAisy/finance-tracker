<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinanceController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [FinanceController::class, 'index'])->name('dashboard');
    
    Route::post('/transactions', [FinanceController::class, 'storeTransaction'])->name('transactions.store');
    Route::delete('/transactions/{id}', [FinanceController::class, 'destroyTransaction'])->name('transactions.destroy');
    
    Route::post('/categories', [FinanceController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{id}', [FinanceController::class, 'destroyCategory'])->name('categories.destroy');
});

require __DIR__.'/auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});