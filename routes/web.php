<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\DoctorPatientController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PharmacistDashboardController;
use App\Http\Controllers\PharmacistPrescriptionController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes (handled by Breeze/Fortify in auth.php)

// Default dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================
// DOCTOR ROUTES
// ============================================
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');

    // Patients CRUD
    Route::resource('patients', DoctorPatientController::class);

    // Examinations
    Route::get('patients/{patient}/examined_at', [ExaminationController::class, 'create'])->name('examinations.create');
    Route::post('examinations', [ExaminationController::class, 'store'])->name('examinations.store');

    // Prescriptions
    Route::get('prescriptions/create/{examination}', [PrescriptionController::class, 'create'])->name('prescriptions.create');
    Route::post('prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::get('prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
    Route::put('prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
});

// ============================================
// PHARMACIST ROUTES
// ============================================
Route::middleware(['auth', 'role:pharmacist'])->prefix('pharmacist')->name('pharmacist.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PharmacistDashboardController::class, 'index'])->name('dashboard');

    // Prescriptions
    Route::get('prescriptions', [PharmacistPrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('prescriptions/{prescription}', [PharmacistPrescriptionController::class, 'show'])->name('prescriptions.show');

    // Payments
    Route::post('prescriptions/{prescription}/pay', [PaymentController::class, 'store'])->name('prescriptions.pay');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
});

require __DIR__.'/auth.php';
