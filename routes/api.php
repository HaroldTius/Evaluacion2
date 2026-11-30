<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('courses/{course}/materials', [CourseController::class, 'materials']);
Route::get('users/{user}/courses', [UserController::class, 'courses']);

Route::apiResource('courses', CourseController::class);
Route::apiResource('materials', MaterialController::class);
Route::apiResource('enrollments', EnrollmentController::class);
Route::apiResource('users', UserController::class);
