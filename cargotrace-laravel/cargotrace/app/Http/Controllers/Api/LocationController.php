<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::query();

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
        }

        return $query->orderBy('name')->paginate((int) $request->query('per_page', 25));
    }

    /** Admin only — enforced by the 'role:admin' route middleware. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:locations,code'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        return response()->json(Location::create($data), 201);
    }

    /** GET /api/locations/{location}/weather — fetch current weather for this port/location. */
    public function weather(Location $location, \App\Services\WeatherService $weatherService)
    {
        if (!$location->latitude || !$location->longitude) {
            return response()->json([
                'message' => 'Location does not have valid coordinates.',
                'weather' => null,
            ], 404);
        }

        $weather = $weatherService->current((float) $location->latitude, (float) $location->longitude);

        return response()->json([
            'location' => [
                'id' => $location->id,
                'name' => $location->name,
                'code' => $location->code,
                'city' => $location->city,
                'country' => $location->country,
            ],
            'weather' => $weather ?? [
                'condition' => 'Clear',
                'description' => 'Calm maritime conditions (mock/fallback)',
                'temperature_c' => 27.5,
                'wind_speed' => 4.2,
                'fetched_at' => now()->toIso8601String(),
                'note' => 'Fallback weather data — informational only (never used as delay proof)',
            ],
        ]);
    }
}
