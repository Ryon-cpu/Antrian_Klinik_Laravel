<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClinicProfileController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\EventStreamController;
use App\Http\Controllers\Api\PracticeController;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\Api\QueueController;
use Illuminate\Support\Facades\Route;

Route::prefix('public')->controller(PublicController::class)->group(function (): void {
    Route::get('/landing-info', 'landingInfo')->middleware('throttle:60,1');
    Route::post('/queues/register', 'registerQueue')->middleware('throttle:10,1');
});
Route::get('/public/events', [EventStreamController::class, 'publicStream'])->middleware('throttle:30,1');

Route::prefix('auth')->controller(AuthController::class)->group(function (): void {
    Route::post('/login', 'login')->middleware('throttle:5,1');
});

Route::middleware(['auth:api', 'staff.active'])->prefix('staff')->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::get('/events', [EventStreamController::class, 'staffStream']);
    Route::post('/practice/toggle', [PracticeController::class, 'toggle']);

    Route::get('/queues', [QueueController::class, 'index']);
    Route::post('/queues/next', [QueueController::class, 'next']);
    Route::post('/queues/{queue}/recall', [QueueController::class, 'recall']);
    Route::post('/queues/{queue}/skip', [QueueController::class, 'skip']);
    Route::post('/queues/{queue}/cancel', [QueueController::class, 'cancel']);
    Route::post('/queues/{queue}/call-skipped', [QueueController::class, 'callSkipped']);
    Route::patch('/queues/{queue}/priority', [QueueController::class, 'priority']);
    Route::post('/queues/{queue}/complete', [QueueController::class, 'complete']);

    Route::get('/clinic-profile', [ClinicProfileController::class, 'show']);
    Route::put('/clinic-profile', [ClinicProfileController::class, 'update']);

    Route::get('/doctors', [DoctorController::class, 'index']);
    Route::post('/doctors', [DoctorController::class, 'store']);
    Route::put('/doctors/{doctor}', [DoctorController::class, 'update']);
    Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy']);
});
