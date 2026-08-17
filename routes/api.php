<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\v1\Central\RoleController;
use App\Http\Controllers\v1\Branch\RoleController as BranchRoleController;
use App\Http\Controllers\v1\Central\StaffController;
use App\Http\Controllers\v1\Central\BranchController;
use App\Http\Controllers\v1\Central\Auth\AuthenticationController;
use App\Http\Controllers\v1\Branch\StaffController as BranchStaffController;
use App\Http\Controllers\v1\Branch\Auth\AuthenticationController as BranchAuthenticationController;
use App\Http\Controllers\v1\Central\PermissionController;

Route::prefix('v1')->group(function () {
    Route::prefix('central')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('login', [AuthenticationController::class, 'login'])->middleware('throttle:5,1');
            Route::post('verify-otp', [AuthenticationController::class, 'verifyOtp'])->middleware('throttle:5,1');

            Route::prefix('password')->group(function () {
                Route::post('reset', [AuthenticationController::class, 'sendPasswordResetLink'])->middleware('throttle:5,1');
                Route::post('finishresetpassword', [AuthenticationController::class, 'finishResetPassword'])->middleware('throttle:5,1');
            });
        });

        Route::middleware(['auth:centralstaffs', 'trust.device'])->group(function () {
            Route::prefix('auth')->group(function () {
                Route::get('profile', [AuthenticationController::class, 'profile']);
                Route::post('logout', [AuthenticationController::class, 'logout']);
            });

            Route::apiResource('staff', StaffController::class)->middleware('permission:manage staff');
            Route::apiResource('branch', BranchController::class)->middleware('permission:manage branches');
            Route::apiResource('role', RoleController::class)->middleware('permission:manage roles');
            Route::apiResource('permission', PermissionController::class)->only('index')->middleware('permission:manage roles');

            Route::prefix('branches')->middleware(['switch.branch'])->group(function () {
                Route::apiResource('branchstaffs', BranchStaffController::class)->middleware('permission:manage branch staff');
                Route::apiResource('role', BranchRoleController::class)->middleware('permission:manage branch roles');
            });
        });
    });

    Route::prefix('branch')->middleware(['identify.branch'])->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('login', [BranchAuthenticationController::class, 'login']);
        });

        Route::middleware(['auth:branchstaffs', 'trust.device'])->group(function () {
            Route::apiResource('branchstaff', BranchStaffController::class)->middleware('permission:manage staff');
            Route::apiResource('role', BranchRoleController::class)->middleware('permission:manage roles');
            Route::apiResource('permission', PermissionController::class)->only('index')->middleware('permission:manage roles');
        });
    });
});
