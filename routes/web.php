<?php

use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // View dashboard alumni
    })->name('dashboard');

    // ... route alumni lainnya
});

// --- DASHBOARD ADMIN ---
// Route yang hanya bisa diakses oleh user yang sudah login DAN memiliki role 'admin'
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Buat view ini
    })->name('admin.dashboard');
    Route::resource('alumnis', AlumniController::class)
        ->names('admin.alumni');
    Route::get('settings', [SettingController::class, 'index'])->name('admin.settings');


    // Tambahkan route admin lainnya di sini
    Route::get('/manage-alumni', function () {
        return view('admin.manage-alumni');
    })->name('admin.manage-alumni');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
