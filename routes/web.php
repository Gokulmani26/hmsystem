<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\InpatientController;
use App\Http\Controllers\ExportController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('patients', PatientController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('appointments', AppointmentController::class);

    Route::get('billing/{appointment}', [BillingController::class,'show'])->name('billing.show');
    Route::post('billing/{appointment}/pay', [BillingController::class,'pay'])->name('billing.pay');

    Route::resource('pharmacy', PharmacyController::class)->only(['index','create','store']);
    Route::post('pharmacy/issue', [PharmacyController::class,'issue'])->name('pharmacy.issue');

    Route::resource('lab', LabController::class)->only(['index','create','store']);
    Route::post('lab/{lab}/results', [LabController::class,'uploadResults'])->name('lab.results');

    Route::get('rooms', [InpatientController::class,'rooms'])->name('rooms.index');
    Route::post('admit', [InpatientController::class,'admit'])->name('admit');
    Route::post('discharge/{admission}', [InpatientController::class,'discharge'])->name('discharge');

    Route::get('export/patients', [ExportController::class,'patientsCsv'])->name('export.patients');
    Route::get('export/appointments', [ExportController::class,'appointmentsCsv'])->name('export.appointments');
    Route::get('export/billing', [ExportController::class,'billingSummary'])->name('export.billing');
});

require __DIR__.'/auth.php';
