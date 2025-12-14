<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [AuthController::class, 'loginPage'])->name('login');

// LOGIN Routes
Route::post('/login-admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::post('/login-bhw', [AuthController::class, 'loginBHW'])->name('login.bhw');

// DASHBOARDS
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/bhw-dashboard', [AdminController::class, 'bhwDashboard'])->name('bhw.dashboard');

// LOGOUT
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
