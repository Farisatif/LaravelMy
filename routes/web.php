<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'homePage']);

// Students CRUD
Route::get('/student', [StudentController::class, 'showStudent']);
Route::post('/student', [StudentController::class, 'store']);
Route::get('/student/{student}', [StudentController::class, 'show']);
Route::get('/student/{student}/edit', [StudentController::class, 'edit']);
Route::put('/student/{student}', [StudentController::class, 'update']);
Route::delete('/student/{student}', [StudentController::class, 'destroy']);

// Courses CRUD
Route::get('/course', [CourseController::class, 'showCourses']);
Route::post('/course', [CourseController::class, 'store']);
Route::get('/course/{course}/image', [CourseController::class, 'image'])->name('course.image');
Route::get('/course/{course}', [CourseController::class, 'show']);
Route::get('/course/{course}/edit', [CourseController::class, 'edit']);
Route::put('/course/{course}', [CourseController::class, 'update']);
Route::delete('/course/{course}', [CourseController::class, 'destroy']);
