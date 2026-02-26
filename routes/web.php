<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatMotorController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::resource('users', UserController::class);
    Route::resource('kategoris', KategoriController::class);
    Route::resource('alat-motors', AlatMotorController::class);
    Route::resource('peminjamen', PeminjamanController::class);
    Route::resource('pengembalians', PengembalianController::class);
    
    Route::post('/peminjamen/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjamen.approve');
    Route::post('/peminjamen/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjamen.reject');
    Route::post('/peminjamen/{peminjaman}/return', [PeminjamanController::class, 'return'])->name('peminjamen.return');
    Route::post('/peminjamen/{peminjaman}/mark-borrowed', [PeminjamanController::class, 'markAsBorrowed'])->name('peminjamen.mark-borrowed');
    
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::post('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    
    // Custom routes for petugas views
    Route::get('/peminjamen', [PetugasController::class, 'peminjamenIndex'])->name('peminjamen.index');
    Route::get('/peminjamen/create', [PetugasController::class, 'peminjamenCreate'])->name('peminjamen.create');
    Route::get('/pengembalians', [PetugasController::class, 'pengembaliansIndex'])->name('pengembalians.index');
    Route::get('/pengembalians/create', [PetugasController::class, 'pengembaliansCreate'])->name('pengembalians.create');
    Route::get('/reports', [PetugasController::class, 'reports'])->name('reports');
    
    // Keep existing resource routes for CRUD operations
    Route::resource('peminjamen', PeminjamanController::class)->except(['index', 'create', 'destroy']);
    Route::resource('pengembalians', PengembalianController::class)->except(['index', 'create']);
    
    Route::post('/peminjamen/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjamen.approve');
    Route::post('/peminjamen/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjamen.reject');
    Route::post('/peminjamen/{peminjaman}/return', [PeminjamanController::class, 'return'])->name('peminjamen.return');
    Route::post('/peminjamen/{peminjaman}/mark-borrowed', [PeminjamanController::class, 'markAsBorrowed'])->name('peminjamen.mark-borrowed');
    
    Route::post('/pengembalians/{pengembalian}/process', [PengembalianController::class, 'process'])->name('pengembalians.process');
    
    Route::post('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});

Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    Route::get('/alat-motors', [PeminjamController::class, 'alatMotors'])->name('alat-motors');
    Route::get('/alat-motors/{alat_motor}', [PeminjamController::class, 'showAlatMotor'])->name('alat-motors.show');
    
    Route::get('/peminjamen/create', [PeminjamController::class, 'create'])->name('peminjamen.create');
    Route::post('/peminjamen', [PeminjamController::class, 'store'])->name('peminjamen.store');
    Route::get('/peminjamen', [PeminjamController::class, 'index'])->name('peminjamen.index');
    Route::get('/peminjamen/{peminjaman}', [PeminjamController::class, 'show'])->name('peminjamen.show');
    Route::get('/peminjamen/{peminjaman}/edit', [PeminjamController::class, 'edit'])->name('peminjamen.edit');
    Route::put('/peminjamen/{peminjaman}', [PeminjamController::class, 'update'])->name('peminjaman.update');
    
    Route::post('/peminjamen/{peminjaman}/return', [PeminjamanController::class, 'return'])->name('peminjamen.return');
    
    // Pengembalian routes
    Route::get('/pengembalians', [PengembalianController::class, 'userIndex'])->name('pengembalians.index');
    Route::get('/pengembalians/create', [PengembalianController::class, 'userReturnForm'])->name('pengembalians.create');
    Route::post('/pengembalians', [PengembalianController::class, 'userReturn'])->name('pengembalians.store');
    Route::get('/pengembalians/{pengembalian}', [PengembalianController::class, 'userShow'])->name('pengembalians.show');
});
