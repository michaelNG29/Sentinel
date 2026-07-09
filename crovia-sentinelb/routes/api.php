<?php

use App\Http\Controllers\Api\AgencyController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\MissingPersonController;
use App\Http\Controllers\Api\MobileReferenceController;
use App\Http\Controllers\Api\SosAlertController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/incident-taxonomy', [MobileReferenceController::class, 'incidentTaxonomy']);

    Route::apiResource('incidents', IncidentController::class);
    Route::apiResource('sos-alerts', SosAlertController::class)->parameters([
        'sos-alerts' => 'sosAlert',
    ]);
    Route::apiResource('missing-persons', MissingPersonController::class)->parameters([
        'missing-persons' => 'missingPerson',
    ]);
    Route::apiResource('agencies', AgencyController::class);
});
