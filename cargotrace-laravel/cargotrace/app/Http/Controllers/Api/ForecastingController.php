<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ForecastingService;
use Illuminate\Http\Request;

class ForecastingController extends Controller
{
    public function __construct(
        private readonly ForecastingService $forecastingService,
    ) {}

    /**
     * Get 7-day predictive arrival & delay risk forecast.
     */
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->forecastingService->getSevenDayForecast(),
        ]);
    }

    /**
     * Estimate voyage distance, transit days, and forecasted arrival for a route.
     */
    public function estimateRoute(Request $request)
    {
        $validated = $request->validate([
            'origin_location_id' => ['required', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['required', 'integer', 'exists:locations,id', 'different:origin_location_id'],
            'departure_date' => ['nullable', 'date'],
        ]);

        $result = $this->forecastingService->estimateRouteTransitDays(
            $validated['origin_location_id'],
            $validated['destination_location_id'],
            $validated['departure_date'] ?? null
        );

        return response()->json([
            'status' => 'success',
            'data' => $result,
        ]);
    }
}

