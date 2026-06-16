<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\TreatmentController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PrescriptionController;
use App\Http\Controllers\Api\DentalPlanController;
use App\Http\Controllers\Api\WaitingRoomController;
use App\Http\Controllers\Api\ClinicSettingController;
use App\Http\Controllers\Api\DashboardController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/dentists', function () {
        return \App\Models\User::where('role', 'dentist')
            ->where('is_active', true)
            ->select('id', 'name', 'specialty')
            ->get();
    });

    Route::get('/patients/stats', [PatientController::class, 'stats']);
    Route::apiResource('patients', PatientController::class);

    Route::get('/appointments/today', [AppointmentController::class, 'today']);
    Route::get('/appointments/stats', [AppointmentController::class, 'stats']);
    Route::apiResource('appointments', AppointmentController::class);

    Route::get('/treatments/stats', [TreatmentController::class, 'stats']);
    Route::apiResource('treatments', TreatmentController::class);

    Route::get('/payments/stats', [PaymentController::class, 'stats']);
    Route::apiResource('payments', PaymentController::class);

    Route::apiResource('prescriptions', PrescriptionController::class);

    Route::apiResource('dental-plans', DentalPlanController::class);
    Route::post('/dental-plans/{dentalPlan}/treatments', [DentalPlanController::class, 'addTreatment']);
    Route::put('/dental-plans/{dentalPlan}/treatments/{treatment}', [DentalPlanController::class, 'updateTreatment']);
    Route::delete('/dental-plans/{dentalPlan}/treatments/{treatment}', [DentalPlanController::class, 'deleteTreatment']);

    Route::get('/waiting-room/stats', [WaitingRoomController::class, 'stats']);
    Route::post('/waiting-room/call-next', [WaitingRoomController::class, 'callNext']);
    Route::post('/waiting-room/reset', [WaitingRoomController::class, 'resetQueue']);
    Route::post('/waiting-room/{waitingRoom}/start', [WaitingRoomController::class, 'startConsultation']);
    Route::post('/waiting-room/{waitingRoom}/complete', [WaitingRoomController::class, 'completeConsultation']);
    Route::post('/waiting-room/{waitingRoom}/absent', [WaitingRoomController::class, 'markAbsent']);
    Route::apiResource('waiting-room', WaitingRoomController::class);

    Route::apiResource('clinic-settings', ClinicSettingController::class);
    Route::get('/clinic-settings/public', [ClinicSettingController::class, 'publicSettings']);
});
