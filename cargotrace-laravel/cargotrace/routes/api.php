<?php

use App\Http\Controllers\Api\AiAnalysisController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\ForecastingController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\MultiModalController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PortController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WeatherController;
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

// ---- Live Global Seaport, Airport & Trucking Weather (Public) --------
Route::get('/weather/current', [WeatherController::class, 'current']);
Route::get('/weather/ports', [WeatherController::class, 'ports']);
Route::get('/weather/airports', [WeatherController::class, 'airports']);
Route::get('/weather/trucking-hubs', [WeatherController::class, 'truckingHubs']);
Route::get('/weather/countries', [WeatherController::class, 'countries']);
Route::get('/weather/voyage', [WeatherController::class, 'voyage']);
Route::get('/weather/shipments/{shipment}', [WeatherController::class, 'shipmentWeather']);
Route::get('/weather/search', [WeatherController::class, 'search']);
Route::get('/weather/overview', [WeatherController::class, 'overview']);

// ---- Live Currency & Forex Rates (Public) ----------------------------
Route::get('/currency/rates', [CurrencyController::class, 'rates']);
Route::post('/currency/convert', [CurrencyController::class, 'convert']);

// ---- Global & National Maritime & Logistics News (Real-Time) ----------
Route::get('/news/latest', [NewsController::class, 'latest']);
Route::get('/news/global', [NewsController::class, 'global']);
Route::get('/news/national', [NewsController::class, 'national']);
Route::get('/reports/news', [NewsController::class, 'latest']);

// ---- AI Maritime & Geopolitical Intelligence Analysis -----------------
Route::post('/news/ai-analyze', [AiAnalysisController::class, 'analyze']);
Route::post('/news/ai-ask', [AiAnalysisController::class, 'ask']);
Route::post('/ai/exception-resolve', [AiAnalysisController::class, 'resolveException']);
Route::post('/ai/shipment-assess', [AiAnalysisController::class, 'assessShipment']);

// ---- Global World Seaports Network (UN/LOCODE & Live Ports) ----------
Route::get('/ports', [PortController::class, 'index']);
Route::get('/ports/online', [PortController::class, 'online']);
Route::post('/ports/sync', [PortController::class, 'sync']);

// ---- Multi-Modal Automotive & Electronics Logistics (Public) ---------
Route::get('/multimodal/overview', [MultiModalController::class, 'overview']);
Route::get('/multimodal/categories', [MultiModalController::class, 'categories']);
Route::get('/multimodal/routes', [MultiModalController::class, 'routes']);
Route::get('/multimodal/hubs', [MultiModalController::class, 'hubs']);
Route::post('/multimodal/simulate-route', [MultiModalController::class, 'simulate']);

