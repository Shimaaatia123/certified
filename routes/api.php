<?php

use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\CertificateController;
use App\Http\Controllers\API\CourseController;
use Illuminate\Support\Facades\Route;

// Public read-only endpoints used by the website
Route::get('/categories/all', [CategoryController::class, 'index']);
Route::get('/courses/all', [CourseController::class, 'index']);
Route::get('/certificates/verify', [CertificateController::class, 'verify']);