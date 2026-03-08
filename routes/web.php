<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegisterCon;
use App\Http\Controllers\PembelianCon;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DepositCon; // Added DepositCon

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('katalog');

Route::get('/register', [RegisterCon::class, 'showRegistrationForm'])->name('register');
Route::post('/register/action', [RegisterCon::class, 'register'])->name('register.action');

// Standard login route for middleware compatibility
Route::get('/login', function() {
    return redirect('/admin/login');
})->name('login');

// Added Deposit GET and POST routes
Route::get('/deposit', [DepositCon::class, 'showDepositPage'])->middleware('auth')->name('deposit');
Route::post('/deposit', [DepositCon::class, 'store'])->middleware('auth')->name('deposit.store'); // Corrected syntax and added a name

Route::post('/pembelian/storeinput', [PembelianCon::class, 'storeinput'])->name('pembelian.store');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
