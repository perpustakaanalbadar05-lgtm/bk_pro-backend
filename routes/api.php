<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::apiResource('schools', \App\Http\Controllers\SchoolController::class)->middleware('role:Super Admin');
    
    // School Admin / Tenant Routes
    Route::apiResource('academic-years', \App\Http\Controllers\AcademicYearController::class);
    Route::apiResource('school-classes', \App\Http\Controllers\SchoolClassController::class);
    Route::apiResource('students', \App\Http\Controllers\StudentController::class);
    Route::apiResource('violations', \App\Http\Controllers\ViolationController::class);
    Route::apiResource('counselings', \App\Http\Controllers\CounselingController::class);
});
