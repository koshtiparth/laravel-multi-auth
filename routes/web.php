<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\CustomerRegisterController;
use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\Auth\VerifyController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Middleware\IsAdmin;

Route::get('/', fn() => view('home'))->name('home');

// Registration pages
Route::get('register/customer', [CustomerRegisterController::class,'show'])->name('register.customer');
Route::post('register/customer', [CustomerRegisterController::class,'store'])->name('register.customer.post');

Route::get('register/admin', [AdminRegisterController::class,'show'])->name('register.admin');
Route::post('register/admin', [AdminRegisterController::class,'store'])->name('register.admin.post');

// Verification
Route::get('verify', [VerifyController::class,'show'])->name('verification.notice');
Route::post('verify', [VerifyController::class,'verify'])->name('verification.verify');
Route::post('verify/resend', [VerifyController::class,'resend'])->name('verification.resend');

// General user logout
Route::post('logout', [AuthController::class,'logout'])->name('logout');

// Admin login
Route::get('login', [AuthController::class,'showLogin'])->name('login');
Route::post('login', [AuthController::class,'login'])->name('login.post');

// Protected routes example
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', IsAdmin::class])  // only verified admins
    ->name('dashboard');

