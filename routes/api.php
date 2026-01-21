<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FakultasController;
use App\Http\Controllers\Api\LokasiKampusController;
use App\Http\Controllers\Api\ProdiController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

   
    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/{id}', [ReportController::class, 'show']);

    Route::middleware('role:mahasiswa')->group(function () {
        Route::post('/reports', [ReportController::class, 'store']);
        Route::put('/reports/{id}', [ReportController::class, 'update']);
        Route::delete('/reports/{id}', [ReportController::class, 'destroy']);
    });

    Route::middleware('role:admin_prodi')->group(function () {

        Route::patch('/reports/{id}/status', [ReportController::class, 'updateStatus']);

        Route::apiResource('fakultas', FakultasController::class);
        Route::apiResource('lokasi-kampus', LokasiKampusController::class);
        Route::apiResource('prodi', ProdiController::class);
        Route::apiResource('users', UserController::class);
    });
});
