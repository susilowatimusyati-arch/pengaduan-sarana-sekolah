<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;

// Load route auth dari Breeze (WAJIB ADA!)
require __DIR__.'/auth.php';

// Route untuk halaman home
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk user biasa dan admin
Route::middleware(['auth'])->group(function () {
    Route::resource('pengaduans', PengaduanController::class);
    
    // Dashboard - redirect sesuai role
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('pengaduans.index');
    })->name('dashboard');
    
    // Profile route (untuk Breeze)
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');
});

// Route untuk Admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.update-status');
});