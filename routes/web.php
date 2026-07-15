<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda Utama
Route::get('/', [LandingPageController::class, 'index']);

// Modul Auth Mahasiswa (Database)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Modul Auth Admin CMS
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

// --- AREA CONTROL PANEL CMS ADMIN ---
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');

    // Rute Baru Penyelaras Konten Section Manager
    Route::post('/sections/update/{section_id}', [AuthController::class, 'updateSectionContent'])->name('admin.sections.update');

    // Jalur manajemen admin sebelumnya...
    Route::post('/users/store', [AuthController::class, 'storeAdmin'])->name('admin.users.store');
    Route::post('/users/update-password/{id}', [AuthController::class, 'updateAdminPassword'])->name('admin.users.update_password');
    Route::delete('/users/delete/{id}', [AuthController::class, 'deleteAdmin'])->name('admin.users.delete');
});

// Logout Global
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pengarah otomatis /admin ke dashboard
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});
