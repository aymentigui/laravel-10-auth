<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;

// Auth
Route::post('/auth/register', [AuthController::class,'register']);
Route::post('/auth/login',    [AuthController::class,'login']);
Route::post('/auth/logout',   [AuthController::class,'logout'])->middleware('auth:sanctum');
Route::get('/auth/me',        [AuthController::class,'me'])->middleware('auth:sanctum');

Route::get("/", function() {
    return response()->json(["message" => "API is running"]);
});

// Email verification (liens signés)
Route::post('/email/verify-code', [VerificationController::class, 'verifyCode']);
Route::post('/email/resend', [VerificationController::class,'resend']); // throttle progressif

// Password reset
Route::post('/password/request-code', [PasswordResetController::class, 'requestCode']);
Route::post('/password/reset-code',   [PasswordResetController::class, 'resetWithCode']);

// Admin (protégés + permissions)
Route::middleware(['auth:sanctum'])->group(function () {
    // Rôles
    Route::get   ('/roles',        [RoleController::class,'index'])->middleware('permission:roles.view');
    Route::post  ('/roles',        [RoleController::class,'store'])->middleware('permission:roles.create');
    Route::get   ('/roles/{id}',   [RoleController::class,'show'])->middleware('permission:roles.view');
    Route::put   ('/roles/{id}',   [RoleController::class,'update'])->middleware('permission:roles.edit');
    Route::delete('/roles/{id}',   [RoleController::class,'destroy'])->middleware('permission:roles.delete');

    // Users
    Route::get   ('/users',        [UserController::class,'index'])->middleware('permission:users.view');
    Route::post  ('/users',        [UserController::class,'store'])->middleware('permission:users.create');
    Route::get   ('/users/{id}',   [UserController::class,'show'])->middleware('permission:users.view');
    Route::put   ('/users/{id}',   [UserController::class,'update'])->middleware('permission:users.edit');
    Route::delete('/users/{id}',   [UserController::class,'destroy'])->middleware('permission:users.delete');
});
