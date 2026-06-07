<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\LecturerController;
use App\Http\Controllers\Api\AccountSettingsController;
use App\Http\Controllers\Api\MahasiswaAccountController;
use App\Http\Controllers\Api\MentorController;
use App\Http\Controllers\Api\FaceRegistrationController;
use App\Http\Controllers\Api\MedicalCaseController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\LocationAreaController;
use App\Http\Controllers\Api\ProfileController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/get-user-vector/{identifier}', [AuthController::class, 'getUserVector']);
Route::post('/login-biometric', [AuthController::class, 'loginBiometric']);
Route::middleware('auth:sanctum')->post('/change-password', [AuthController::class, 'changePassword']);

Route::get('/students', [StudentController::class, 'index']);
Route::post('/students', [StudentController::class, 'store']);
Route::put('/students/{id}', [StudentController::class, 'update']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);

Route::get('/lecturers', [LecturerController::class, 'index']);
Route::post('/lecturers', [LecturerController::class, 'store']);
Route::put('/lecturers/{id}', [LecturerController::class, 'update']);
Route::delete('/lecturers/{id}', [LecturerController::class, 'destroy']); 

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut']);
    Route::get('/attendance/today', [AttendanceController::class, 'getToday']);
    Route::get('/attendance/history', [AttendanceController::class, 'history']);
    
    // Phase 4 Routes
    Route::post('/user/profile', [ProfileController::class, 'update']);
    Route::post('/user/fcm-token', [ProfileController::class, 'updateFcmToken']);
    Route::post('/admin/attendance/{id}/reset-flag', [AttendanceController::class, 'resetFlag']);
    Route::get('/admin/attendance/history', [AttendanceController::class, 'adminHistory']);
    Route::get('/admin/attendance/export', [AttendanceController::class, 'exportCsv']);
    Route::get('/admin/attendance/{id}', [AttendanceController::class, 'show']);
    Route::delete('/admin/attendance/{id}', [AttendanceController::class, 'destroy']);

    Route::get('/lecturer/profile', [AccountSettingsController::class, 'getProfile']);
    Route::post('/lecturer/profile', [AccountSettingsController::class, 'updateProfile']);
    Route::put('/lecturer/password', [AccountSettingsController::class, 'updatePassword']);
    Route::post('/lecturer/locations', [LocationAreaController::class, 'store']);
    Route::post('/lecturer/register-face', [FaceRegistrationController::class, 'registerFace']);
    Route::get('/lecturer/pending-cases', [MedicalCaseController::class, 'getPendingCases']);
    Route::post('/lecturer/verify-case/{id}', [MedicalCaseController::class, 'verifyCase']);
    Route::get('/lecturer/pending-cases', [MedicalCaseController::class, 'getLecturerCases']);
    Route::get('/admin/mentorship', [MentorController::class, 'index']);
    Route::post('/admin/update-mentor', [MentorController::class, 'updateMentor']);
    Route::get('/admin/users', [FaceRegistrationController::class, 'getUsers']);
    Route::post('/admin/reset-face/{id}', [FaceRegistrationController::class, 'resetFace']);
    
    // Admin Locations
    Route::get('/admin/locations', [LocationAreaController::class, 'index']);
    Route::post('/admin/locations', [LocationAreaController::class, 'store']);
    Route::put('/admin/locations/{id}', [LocationAreaController::class, 'update']);
    Route::delete('/admin/locations/{id}', [LocationAreaController::class, 'destroy']);
    Route::get('/admin/locations/{id}/users', [LocationAreaController::class, 'getAssignedUsers']);
    Route::post('/admin/locations/{id}/users', [LocationAreaController::class, 'syncUsers']);
    Route::post('/admin/locations/{id}/approve', [LocationAreaController::class, 'approve']);
    Route::post('/admin/locations/{id}/reject', [LocationAreaController::class, 'reject']);
    Route::get('/admin/users/{id}/locations', [LocationAreaController::class, 'getUserLocations']);
    Route::post('/admin/users/{id}/locations', [LocationAreaController::class, 'syncUserLocations']);

    // Admin Schedule Templates
    Route::get('/admin/schedules', [ScheduleController::class, 'index']);
    Route::post('/admin/schedules', [ScheduleController::class, 'store']);
    Route::get('/admin/schedules/{id}', [ScheduleController::class, 'show']);
    Route::put('/admin/schedules/{id}', [ScheduleController::class, 'update']);
    Route::delete('/admin/schedules/{id}', [ScheduleController::class, 'destroy']);
    Route::get('/admin/schedules/{id}/users', [ScheduleController::class, 'getAssignedUsers']);
    Route::post('/admin/schedules/{id}/users', [ScheduleController::class, 'assignUsers']);
    
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/mahasiswa/profile', [MahasiswaAccountController::class, 'getProfile']);
    Route::post('/mahasiswa/profile', [MahasiswaAccountController::class, 'updateProfile']);
    Route::put('/mahasiswa/password', [MahasiswaAccountController::class, 'updatePassword']);
    Route::get('/mahasiswa/konsulen', [MedicalCaseController::class, 'getKonsulen']);
    Route::get('/mahasiswa/cases', [MedicalCaseController::class, 'index']);
    Route::post('/mahasiswa/cases', [MedicalCaseController::class, 'store']);
});