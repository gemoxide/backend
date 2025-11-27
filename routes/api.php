<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Products\ProductController;
use App\Http\Controllers\Api\Otp\OtpController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Admin\RoleController;
use App\Http\Controllers\Api\Admin\PermissionController;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);

        //Tanan API nga need mo login ang user dapat butangan ug middleware
        Route::middleware('auth:api')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/users', [AuthController::class, 'users']);
            Route::get('/user', [AuthController::class, 'user']);
            Route::post('/signature', [UserController::class, 'uploadSignature']);
            Route::post('/avatar', [UserController::class, 'uploadAvatar']);
            // ->middleware('role:User|Admin');
            // ->middleware('permission:user.create.user'); //or pwede pud ani :D
        });
    });

    Route::middleware('auth:api')->group(function () {
        Route::prefix('products')->group(function () {
            Route::get('/', [ProductController::class, 'index']);
            Route::post('/', [ProductController::class, 'store']);

            Route::prefix('export')->group(function () {
                Route::get('/pdf', [ProductController::class, 'exportPdf']);
                Route::get('/excel', [ProductController::class, 'exportExcel']);
            });

            Route::prefix('{product}')->group(function () {
                Route::get('/', [ProductController::class, 'show']);
                Route::put('/', [ProductController::class, 'update']);
                Route::delete('/', [ProductController::class, 'destroy']);

                Route::prefix('export')->group(function () {
                    Route::get('/word', [ProductController::class, 'generateProductListWord']);
                });
            });
        });

        //For admin
        Route::prefix('admin')->group(function () {
            Route::prefix('roles')->group(function () {
                Route::post('/', [RoleController::class, 'store']);
                Route::get('/{type?}', [RoleController::class, 'index']);

                Route::prefix('{role}')->group(function () {
                    Route::get('/', [RoleController::class, 'show']);
                    Route::patch('/', [RoleController::class, 'update']);
                    Route::delete('/', [RoleController::class, 'delete']);
                });
            });
            Route::prefix('permissions')->group(function () {
                Route::post('/sort', [PermissionController::class, 'sortPermissions']);
                Route::get('/{type?}', [PermissionController::class, 'index']);
            });
            Route::prefix('users')->as('users.')->group(function () {
                Route::post('/', [AdminUserController::class, 'store'])->name('store');

                Route::prefix('{user}')->group(function () {
                    Route::get('/', [AdminUserController::class, 'show'])->name('show');
                    Route::patch('/', [AdminUserController::class, 'update'])->name('update');
                    Route::delete('/', [AdminUserController::class, 'delete'])->name('delete');
                });

                Route::get('/', [AdminUserController::class, 'index'])->name('index');
            });
        });

        Route::prefix('users')->as('users.')->group(function () {
            Route::prefix('{user}')->group(function () {
                Route::patch('change-password', [AdminUserController::class, 'updatePassword'])->name('update.password');
            });
        });
    });

    Route::prefix('otp')->group(function () {
        Route::post('/send', [OtpController::class, 'send']);
        Route::post('/verify', [OtpController::class, 'verify']);
    });

    Route::prefix('otp2')->group(function () {
        Route::post('/send', [OtpController::class, 'send']);
        Route::post('/verify', [OtpController::class, 'verify']);
    });
});
