<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\V1\AngsuranController;
use App\Http\Controllers\Api\V1\ReminderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::post(
    '/webhooks/fonnte/status/{secret}',
    [ReminderController::class, 'fonnteStatus']
);

Route::middleware('auth.api:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', [AuthController::class, 'me']);

    Route::prefix('v1')->group(function () {
        Route::get('/angsuran', [AngsuranController::class, 'index'])->name('angsuran.index');

        Route::prefix('reminder')->group(function () {
            Route::post('/manual', [
                ReminderController::class,
                'manual'
            ]);

            Route::post('/automatic', [
                ReminderController::class,
                'automatic'
            ]);

            Route::patch('/manual/{id}/confirm', [
                ReminderController::class,
                'confirmManual'
            ]);

            Route::patch('/manual/{id}/skip', [
                ReminderController::class,
                'skipManual'
            ]);

            Route::get('/status/{id}', [
                ReminderController::class,
                'status'
            ]);
        });
    });
});
