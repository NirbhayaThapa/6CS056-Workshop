<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect('/courses')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Course search route - place before resource route
    Route::get(
        '/courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Course resource routes
    Route::resource('courses', CourseController::class);

    Route::get(
"/students/data",
[StudentController::class, "data"]
)->name("students.data");

    // Student resource routes
    Route::resource('students', StudentController::class);
});