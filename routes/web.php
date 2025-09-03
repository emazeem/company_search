<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return redirect()->route('companies');
});

// Company Search & Details
Route::get('/companies', [CompanyController::class, 'search'])->name('companies');
Route::get('/companies/{country}/{id}', [CompanyController::class, 'show'])->name('companies.show');


Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
