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

    // Patients — all authenticated roles
    Route::get('/patients/stats', [PatientController::class, 'stats']);
    Route::apiResource('patients', PatientController::class);

    // Appointments — all authenticated roles
    Route::get('/appointments/today', [AppointmentController::class, 'today']);
    Route::get('/appointments/stats', [AppointmentController::class, 'stats']);
    Route::apiResource('appointments', AppointmentController::class);

    // Treatments — all authenticated roles
    Route::get('/treatments/stats', [TreatmentController::class, 'stats']);
    Route::apiResource('treatments', TreatmentController::class);

    // Payments — admin and receptionist only for writes
    Route::get('/payments/stats', [PaymentController::class, 'stats']);
    Route::post('/payments', [PaymentController::class, 'store'])->middleware('role:admin,receptionist');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->middleware('role:admin,receptionist');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->middleware('role:admin,receptionist');
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/payments/{payment}', [PaymentController::class, 'show']);

    // Prescriptions — admin and dentist only for writes
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->middleware('role:admin,dentist');
    Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->middleware('role:admin,dentist');
    Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->middleware('role:admin,dentist');
    Route::get('/prescriptions', [PrescriptionController::class, 'index']);
    Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show']);

    // Dental plans — admin and dentist only for writes
    Route::post('/dental-plans', [DentalPlanController::class, 'store'])->middleware('role:admin,dentist');
    Route::put('/dental-plans/{dentalPlan}', [DentalPlanController::class, 'update'])->middleware('role:admin,dentist');
    Route::delete('/dental-plans/{dentalPlan}', [DentalPlanController::class, 'destroy'])->middleware('role:admin,dentist');
    Route::get('/dental-plans', [DentalPlanController::class, 'index']);
    Route::get('/dental-plans/{dentalPlan}', [DentalPlanController::class, 'show']);
    Route::post('/dental-plans/{dentalPlan}/treatments', [DentalPlanController::class, 'addTreatment'])->middleware('role:admin,dentist');
    Route::put('/dental-plans/{dentalPlan}/treatments/{treatment}', [DentalPlanController::class, 'updateTreatment'])->middleware('role:admin,dentist');
    Route::delete('/dental-plans/{dentalPlan}/treatments/{treatment}', [DentalPlanController::class, 'deleteTreatment'])->middleware('role:admin,dentist');

    // Waiting room — admin only for reset
    Route::get('/waiting-room/stats', [WaitingRoomController::class, 'stats']);
    Route::post('/waiting-room/call-next', [WaitingRoomController::class, 'callNext']);
    Route::post('/waiting-room/reset', [WaitingRoomController::class, 'resetQueue'])->middleware('role:admin');
    Route::post('/waiting-room/{waitingRoom}/start', [WaitingRoomController::class, 'startConsultation']);
    Route::post('/waiting-room/{waitingRoom}/complete', [WaitingRoomController::class, 'completeConsultation']);
    Route::post('/waiting-room/{waitingRoom}/absent', [WaitingRoomController::class, 'markAbsent']);
    Route::apiResource('waiting-room', WaitingRoomController::class);

    // Clinic settings — admin only for update
    Route::get('/clinic-settings/public', [ClinicSettingController::class, 'publicSettings']);
    Route::get('/clinic-settings', [ClinicSettingController::class, 'index']);
    Route::get('/clinic-settings/{clinicSetting}', [ClinicSettingController::class, 'show']);
    Route::put('/clinic-settings/{clinicSetting}', [ClinicSettingController::class, 'update'])->middleware('role:admin');
    Route::post('/clinic-settings', [ClinicSettingController::class, 'store'])->middleware('role:admin');
    Route::delete('/clinic-settings/{clinicSetting}', [ClinicSettingController::class, 'destroy'])->middleware('role:admin');
});
