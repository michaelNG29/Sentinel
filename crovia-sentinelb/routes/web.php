<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\MapController;
use App\Http\Controllers\Web\PublicDirectoryController;
use App\Http\Controllers\Web\SosController;
use App\Http\Controllers\Web\CitizenAuthController;
use App\Services\EmergencyRoutingService;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [CitizenAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CitizenAuthController::class, 'login'])->name('citizen.login');
    Route::get('/register', [CitizenAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CitizenAuthController::class, 'register'])->name('citizen.register');
});

Route::post('/logout', [CitizenAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/report', [ReportController::class, 'create'])->name('report.create');
    Route::post('/report', [ReportController::class, 'store'])->name('report.store');
    Route::post('/sos', [SosController::class, 'store'])->name('sos.store');
});

Route::get('/map', [MapController::class, 'index'])->name('map.index');
Route::get('/map/markers', [MapController::class, 'markers'])->name('map.markers');
Route::get('/incidents', [PublicDirectoryController::class, 'incidents'])->name('public.incidents');
Route::get('/alerts', [PublicDirectoryController::class, 'alerts'])->name('public.alerts');
Route::get('/agencies', [PublicDirectoryController::class, 'agencies'])->name('public.agencies');
Route::get('/hospitals', [PublicDirectoryController::class, 'hospitals'])->name('public.hospitals');
Route::get('/ambulances', [PublicDirectoryController::class, 'ambulances'])->name('public.ambulances');
Route::get('/risk-zones', [PublicDirectoryController::class, 'riskZones'])->name('public.risk-zones');
Route::get('/missing', [PublicDirectoryController::class, 'missing'])->name('public.missing');

Route::middleware('auth')->get('/admin/operation-alerts/unread-count', function (EmergencyRoutingService $routing) {
    return response()->json([
        'count' => $routing->unreadNotificationCount(),
    ]);
})->name('admin.operation-alerts.unread-count');
