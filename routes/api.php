<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\Admin\DoctorManagementController;
use App\Http\Controllers\Api\v1\Admin\ClinicController;
use App\Http\Controllers\Api\v1\Admin\StatsController;
use App\Http\Controllers\Api\v1\Public\DoctorController as PublicDoctorController;
use App\Http\Controllers\Api\v1\Public\ReviewController as PublicReviewController;
use App\Http\Controllers\Api\v1\Public\BloodBankController;
use App\Http\Controllers\Api\v1\Public\AppointmentBookingController as PublicBookingController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->middleware('throttle:3,1');
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/refresh-token', [AuthController::class, 'refreshToken']);

Route::middleware(['auth:sanctum', 'check.token.expiry'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::prefix('admin')->group(function () {
        Route::middleware('super_admin')->group(function () {
            Route::apiResource('doctors', DoctorManagementController::class);
            Route::get('stats', [StatsController::class, 'index']);
        });

        Route::apiResource('clinics', ClinicController::class);
    });

    Route::prefix('clinic')->group(function () {
        Route::apiResource('patients', \App\Http\Controllers\Api\v1\Clinic\PatientController::class);

        // Doctor Schedules
        Route::get('schedules', [\App\Http\Controllers\Api\v1\Clinic\DoctorScheduleController::class, 'index']);
        Route::post('schedules', [\App\Http\Controllers\Api\v1\Clinic\DoctorScheduleController::class, 'store']);
        Route::post('schedules/bulk', [\App\Http\Controllers\Api\v1\Clinic\DoctorScheduleController::class, 'bulkSet']);
        Route::delete('schedules/{id}', [\App\Http\Controllers\Api\v1\Clinic\DoctorScheduleController::class, 'destroy']);

        // Appointments
        Route::get('appointments/available-slots', [\App\Http\Controllers\Api\v1\Clinic\AppointmentController::class, 'availableSlots']);
        Route::apiResource('appointments', \App\Http\Controllers\Api\v1\Clinic\AppointmentController::class)->only(['index', 'store', 'show']);
        Route::patch('appointments/{id}/cancel', [\App\Http\Controllers\Api\v1\Clinic\AppointmentController::class, 'cancel']);
        Route::patch('appointments/{id}/confirm', [\App\Http\Controllers\Api\v1\Clinic\AppointmentController::class, 'confirm']);
        Route::patch('appointments/{id}/complete', [\App\Http\Controllers\Api\v1\Clinic\AppointmentController::class, 'complete']);
        
        // Queue
        Route::get('queue/{doctorId}', [\App\Http\Controllers\Api\v1\Clinic\QueueController::class, 'show']);
        Route::put('queue/{doctorId}/advance', [\App\Http\Controllers\Api\v1\Clinic\QueueController::class, 'advance']);
    });
});

Route::prefix('public')->middleware('throttle:120,1')->group(function () {
    Route::get('doctors', [PublicDoctorController::class, 'index']);
    Route::get('doctors/{doctor}', [PublicDoctorController::class, 'show']);
    Route::get('specialties', [PublicDoctorController::class, 'specialties']);
    Route::get('locations', [PublicDoctorController::class, 'locations']);

    Route::prefix('blood-bank')->group(function () {
        Route::get('donors', [BloodBankController::class, 'donors']);
        Route::post('donors', [BloodBankController::class, 'storeDonor']);
        Route::get('requests', [BloodBankController::class, 'requests']);
        Route::post('requests', [BloodBankController::class, 'storeRequest']);
        Route::get('hospitals', [BloodBankController::class, 'getHospitals']);
    });
    
    Route::get('reviews', [PublicReviewController::class, 'index']);
    Route::post('reviews', [PublicReviewController::class, 'store']);
    
    Route::get('appointments/available-slots', [PublicBookingController::class, 'availableSlots']);
    Route::post('appointments/book', [PublicBookingController::class, 'store']);
});
