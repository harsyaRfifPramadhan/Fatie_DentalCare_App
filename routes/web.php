<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\TrainingDataController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::view('/', 'landing')->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin klinik ----------
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/pendaftaran/baru', [RegistrationController::class, 'create'])->name('registrations.create');
        Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('registrations.store');

        Route::get('/pasien', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/pasien/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/pasien/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::delete('/pasien/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');

        Route::get('/data-training', [TrainingDataController::class, 'index'])->name('training.index');
        Route::post('/data-training', [TrainingDataController::class, 'store'])->name('training.store');
        Route::delete('/data-training/{training}', [TrainingDataController::class, 'destroy'])->name('training.destroy');
    });

// ---------- Dokter (dikerjakan pada tahap berikutnya) ----------
Route::middleware(['auth', RoleMiddleware::class . ':dokter'])
    ->prefix('dokter')
    ->name('dokter.')
    ->group(function () {
        Route::view('/', 'dokter.index')->name('index');
    });
