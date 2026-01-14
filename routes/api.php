<?php

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\CourseController;
use App\Http\Controllers\API\v1\TestApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    //Create Courses
    Route::post('course', [CourseController::class, 'store']);

    //Get Course by id
    Route::get('courses/{id}', [CourseController::class, 'show']);

    //Update Course
    Route::put('courses/{id}', [CourseController::class, 'update']);

    //Get Courses
    Route::get('courses', [CourseController::class, 'index']);

    //Route Delete Course
    Route::delete('courses/{id}', [CourseController::class, 'destroy']);
});


