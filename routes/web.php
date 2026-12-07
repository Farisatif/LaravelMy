<?php
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'homePage']);

Route::get('/student', [StudentController::class, 'showStudent']);

Route::get('/course', [CourseController::class, 'showCourses']);
