<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController; //ya
use App\Http\Controllers\DepartmentController; //ya
use App\Http\Controllers\DoctorController;//ya
use App\Http\Controllers\MedicineController;//ya
use App\Http\Controllers\PatientController;//ya


// ======================= departments =======================
Route::get('departments', [DepartmentController::class, 'index'])->name('api.v1.departments.index');
Route::post('departments', [DepartmentController::class, 'store'])->name('api.v1.departments.store');
Route::get('departments/{department}', [DepartmentController::class, 'show'])->name('api.v1.departments.show');

// ======================= doctors =======================
Route::get('doctors', [DoctorController::class, 'index'])->name('api.v1.doctors.index');
Route::post('doctors', [DoctorController::class, 'store'])->name('api.v1.doctors.store');
Route::get('doctors/{doctor}', [DoctorController::class, 'show'])->name('api.v1.doctors.show');

// ======================= medicines =======================
Route::get('medicines', [MedicineController::class, 'index'])->name('api.v1.medicines.index');
Route::post('medicines', [MedicineController::class, 'store'])->name('api.v1.medicines.store');
Route::get('medicines/{medicine}', [MedicineController::class, 'show'])->name('api.v1.medicines.show');

// ======================= patients =======================
Route::get('patients', [PatientController::class, 'index'])->name('api.v1.patients.index');
Route::post('patients', [PatientController::class, 'store'])->name('api.v1.patients.store');
Route::get('patients/{patient}', [PatientController::class, 'show'])->name('api.v1.patients.show');

// ======================= APPOINTMENTS =======================
Route::get('appointments', [AppointmentController::class, 'index'])->name('api.v1.appointments.index');
Route::post('appointments', [AppointmentController::class, 'store'])->name('api.v1.appointments.store');
Route::get('appointments/{appointment}', [AppointmentController::class, 'show'])->name('api.v1.appointments.show');
