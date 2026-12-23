<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

$secretPath = trim(env('ADMIN_SECRET_PATH', 'kunci-rasyid-2026'), '/');

// Halaman utama (publik & admin)
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');

// Jalur rahasia masuk (hanya kamu yang tahu)
Route::get('/' . $secretPath, [AdminController::class, 'showLogin'])->name('admin.secret');
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

// Register akun admin baru
Route::get('/admin/register', [AdminController::class, 'showRegister'])->name('admin.register');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register.submit');

// Logout
Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// Dashboard & CRUD Admin (wajib login)
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // Kelola akun admin (ganti email, ganti password, hapus akun)
        Route::put('/account/credentials', [AdminController::class, 'updateAccount'])->name('account.update');
        Route::delete('/account/{user}', [AdminController::class, 'destroyAccount'])->name('account.destroy');

        Route::post('/projects', [AdminController::class, 'storeProject'])->name('projects.store');
        Route::put('/projects/{project}', [AdminController::class, 'updateProject'])->name('projects.update');
        Route::delete('/projects/{project}', [AdminController::class, 'destroyProject'])->name('projects.destroy');

        Route::post('/experiences', [AdminController::class, 'storeExperience'])->name('experiences.store');
        Route::put('/experiences/{experience}', [AdminController::class, 'updateExperience'])->name('experiences.update');
        Route::delete('/experiences/{experience}', [AdminController::class, 'destroyExperience'])->name('experiences.destroy');

        Route::post('/skills', [AdminController::class, 'storeSkill'])->name('skills.store');
        Route::put('/skills/{skill}', [AdminController::class, 'updateSkill'])->name('skills.update');
        Route::delete('/skills/{skill}', [AdminController::class, 'destroySkill'])->name('skills.destroy');
    });