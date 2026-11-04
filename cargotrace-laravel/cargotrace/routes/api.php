<?php

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\ForecastingController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PortController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// ---- Authentication -------------------------------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // ---- Shipments ---------------------------------------------------
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show']);
    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->middleware('role:admin,operator');
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentController::class, 'update'])
        ->middleware('role:admin,operator');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])
        ->middleware('role:admin');
    Route::patch('/shipments/{shipment}/status', [ShipmentController::class, 'transition'])
        ->middleware('role:admin,operator');

    // ---- Tracking (nested) --------------------------------------------
    Route::get('/shipments/{shipment}/tracking', [TrackingController::class, 'index']);
    Route::post('/shipments/{shipment}/tracking', [TrackingController::class, 'store'])
        ->middleware('role:admin,operator');

    // ---- Exceptions -----------------------------------------------------
    Route::get('/exceptions', [ExceptionController::class, 'indexAll']);
    Route::get('/shipments/{shipment}/exceptions', [ExceptionController::class, 'index']);
    Route::post('/shipments/{shipment}/exceptions', [ExceptionController::class, 'store'])
        ->middleware('role:admin,operator');
    Route::patch('/exceptions/{exception}', [ExceptionController::class, 'update'])
        ->middleware('role:admin,operator');

    // ---- Related resources ---------------------------------------------
    Route::get('/carriers', [CarrierController::class, 'index']);
    Route::post('/carriers', [CarrierController::class, 'store'])->middleware('role:admin');
    Route::get('/locations', [LocationController::class, 'index']);
    Route::post('/locations', [LocationController::class, 'store'])->middleware('role:admin');
    Route::get('/locations/{location}/weather', [LocationController::class, 'weather']);

    // ---- Admin Management -----------------------------------------------
    Route::get('/users', [UserController::class, 'index'])->middleware('role:admin');
    Route::patch('/users/{user}', [UserController::class, 'update'])->middleware('role:admin');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware('role:admin');

    // ---- Notifications --------------------------------------------------
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    // ---- Dashboard -------------------------------------------------------
    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);

    // ---- Predictive ETA & Delay Forecasting -----------------------------
    Route::get('/reports/forecasting', [ForecastingController::class, 'index']);
    Route::post('/forecast/route', [ForecastingController::class, 'estimateRoute']);
});

// ---- Live Currency & Forex Rates (Public) ----------------------------
Route::get('/currency/rates', [CurrencyController::class, 'rates']);
Route::post('/currency/convert', [CurrencyController::class, 'convert']);

// ---- Global & National Maritime & Logistics News (Real-Time) ----------
Route::get('/news/latest', [NewsController::class, 'latest']);
Route::get('/news/global', [NewsController::class, 'global']);
Route::get('/news/national', [NewsController::class, 'national']);
Route::get('/reports/news', [NewsController::class, 'latest']);

// ---- Global World Seaports Network (UN/LOCODE & Live Ports) ----------
Route::get('/ports', [PortController::class, 'index']);
Route::get('/ports/online', [PortController::class, 'online']);
Route::post('/ports/sync', [PortController::class, 'sync']);
