<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MotherBusinessController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/auth/login', [AuthController::class, 'showLogin'])->name('tyro-login.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/auth/register', [AuthController::class, 'showRegister'])->name('tyro-login.register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Document alerts and file routing
    Route::get('/documents/expiring', [DocumentController::class, 'expiring'])->name('documents.expiring');
    Route::get('/documents/expired', [DocumentController::class, 'expired'])->name('documents.expired');
    Route::get('/documents/{document}/download', [DocumentController::class, 'viewFile'])->name('documents.download');

    Route::resource('mother-businesses', MotherBusinessController::class);
    Route::resource('businesses', BusinessController::class);
    Route::resource('documents', DocumentController::class);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/staff', [SettingsController::class, 'storeStaff'])->name('settings.staff.store');
    Route::get('/settings/staff/{id}/edit', [SettingsController::class, 'editStaff'])->name('settings.staff.edit');
    Route::put('/settings/staff/{id}', [SettingsController::class, 'updateStaff'])->name('settings.staff.update');
    Route::delete('/settings/staff/{id}', [SettingsController::class, 'destroyStaff'])->name('settings.staff.destroy');
});
