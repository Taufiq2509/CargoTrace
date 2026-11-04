<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Minimal external API integration (OpenWeatherMap current-weather endpoint).
 * Satisfies the "minimum one geocoding/weather integration" requirement.
 *
 * Informational only — weather is never used as proof or prediction of delay,
 * per the brief ("Jangan mengklaim weather sebagai bukti prediksi delay").
 */
class WeatherService
{
    private const BASE_URL = 'https://api.openweathermap.org/data/2.5/weather';

    public function current(float $latitude, float $longitude): ?array
    {
        $apiKey = config('services.openweather.key');

        if (empty($apiKey)) {
            Log::warning('WeatherService: OPENWEATHER_API_KEY not configured.');
            return null;
        }

        try {
            $response = Http::timeout(5)
                ->retry(1, 200)
                ->get(self::BASE_URL, [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'appid' => $apiKey,
                    'units' => 'metric',
                ]);

            if ($response->failed()) {
                Log::warning('WeatherService: upstream error', [
                    'status' => $response->status(),
                ]);
                return null;
            }

            $data = $response->json();

            if (empty($data) || !isset($data['weather'][0])) {
                return null;
            }

            return [
                'condition' => $data['weather'][0]['main'] ?? null,
                'description' => $data['weather'][0]['description'] ?? null,
                'temperature_c' => $data['main']['temp'] ?? null,
                'wind_speed' => $data['wind']['speed'] ?? null,
                'fetched_at' => now()->toIso8601String(),
            ];
        } catch (\Throwable $e) {
            // Network/timeout failures must never break the shipment flow —
            // weather is supplementary, not a dependency of core business rules.
            Log::error('WeatherService: request failed', ['message' => $e->getMessage()]);
            return null;
        }
    }
}
