<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MultiModalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MultiModalController extends Controller
{
    public function __construct(
        private readonly MultiModalService $multiModalService
    ) {}

    /**
     * GET /api/multimodal/overview
     * Returns multi-modal logistics overview statistics, mode breakdowns, and fleet telemetry.
     */
    public function overview(): JsonResponse
    {
        return response()->json($this->multiModalService->getOverviewStats());
    }

    /**
     * GET /api/multimodal/categories
     * Returns automotive components & electronics catalog with handling rules and certifications.
     */
    public function categories(): JsonResponse
    {
        return response()->json($this->multiModalService->getCategories());
    }

    /**
     * GET /api/multimodal/routes
     * Returns pre-configured strategic multi-modal logistics corridors.
     */
    public function routes(): JsonResponse
    {
        return response()->json($this->multiModalService->getMultiModalRoutes());
    }

    /**
     * GET /api/multimodal/hubs
     * Returns strategic logistics hubs (Airports, Industrial Tech Hubs, Seaports).
     */
    public function hubs(): JsonResponse
    {
        return response()->json($this->multiModalService->getHubs());
    }

    /**
     * POST /api/multimodal/simulate-route
     * Computes optimal multi-modal breakdown (Road first/last mile + Sea/Air long haul)
     * for automotive components and electronics.
     */
    public function simulate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'origin' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
            'cargo_category' => 'nullable|string|in:AUTOMOTIVE,ELECTRONICS,EV_BATTERY,PRECISION_TECH',
            'weight_kg' => 'nullable|numeric|min:0.1|max:100000',
            'urgency' => 'nullable|string|in:STANDARD,EXPRESS,ECONOMY,standard,express,economy',
        ]);

        $result = $this->multiModalService->simulateRoute(
            originCode: $validated['origin'],
            destinationCode: $validated['destination'],
            cargoCategory: $validated['cargo_category'] ?? 'AUTOMOTIVE',
            weightKg: (float) ($validated['weight_kg'] ?? 1250.0),
            urgency: strtoupper($validated['urgency'] ?? 'STANDARD')
        );

        return response()->json($result);
    }
}
