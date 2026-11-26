<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function __construct(
        private readonly WeatherService $weatherService,
    ) {}

    /**
     * GET /api/weather/current
     * Returns current weather for a specific port code or geographic coordinates.
     */
    public function current(Request $request)
    {
        if ($code = $request->query('code')) {
            $portWeather = $this->weatherService->getPortWeather($code);
            if (!$portWeather) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Pelabuhan dengan kode '{$code}' tidak ditemukan.",
                ], 404);
            }
            return response()->json([
                'status' => 'success',
                'data' => $portWeather,
            ]);
        }

        $lat = $request->query('lat');
        $lng = $request->query('lng', $request->query('lon'));

        if ($lat !== null && $lng !== null) {
            $weather = $this->weatherService->current((float) $lat, (float) $lng);
            return response()->json([
                'status' => 'success',
                'latitude' => (float) $lat,
                'longitude' => (float) $lng,
                'weather' => $weather,
            ]);
        }

        // Default to Tanjung Priok, Jakarta (IDTPP) if no params provided
        $defaultPort = $this->weatherService->getPortWeather('IDTPP');
        return response()->json([
            'status' => 'success',
            'data' => $defaultPort,
        ]);
    }

    /**
     * GET /api/weather/ports
     * Returns real-time maritime weather across world seaports.
     */
    public function ports(Request $request)
    {
        $continent = $request->query('continent');
        $country = $request->query('country');
        $search = $request->query('search', $request->query('q'));
        $limit = (int) $request->query('limit', 62);

        $ports = $this->weatherService->getAllPortsWeather($continent, $search, $limit, $country);

        return response()->json([
            'status' => 'success',
            'total_ports' => count($ports),
            'continent_filter' => $continent ?: 'all',
            'country_filter' => $country ?: 'all',
            'has_openweather_key' => !empty($this->weatherService->getApiKey()),
            'ports' => $ports,
        ]);
    }

    /**
     * GET /api/weather/countries
     * Returns real-time maritime weather aggregated by country worldwide.
     */
    public function countries(Request $request)
    {
        $continent = $request->query('continent');
        $countries = $this->weatherService->getCountriesWeather($continent);

        return response()->json([
            'status' => 'success',
            'total_countries' => count($countries),
            'continent_filter' => $continent ?: 'all',
            'countries' => $countries,
        ]);
    }

    /**
     * GET /api/weather/airports
     * Returns real-time aviation weather across international air cargo hubs.
     */
    public function airports(Request $request)
    {
        $continent = $request->query('continent');
        $country = $request->query('country');
        $search = $request->query('search', $request->query('q'));

        $airports = $this->weatherService->getAirportsWeather($continent, $search, $country);

        return response()->json([
            'status' => 'success',
            'total_airports' => count($airports),
            'continent_filter' => $continent ?: 'all',
            'airports' => $airports,
        ]);
    }

    /**
     * GET /api/weather/trucking-hubs
     * Returns real-time road & highway weather across major industrial trucking terminals.
     */
    public function truckingHubs(Request $request)
    {
        $continent = $request->query('continent');
        $country = $request->query('country');
        $search = $request->query('search', $request->query('q'));

        $hubs = $this->weatherService->getTruckingHubsWeather($continent, $search, $country);

        return response()->json([
            'status' => 'success',
            'total_hubs' => count($hubs),
            'continent_filter' => $continent ?: 'all',
            'hubs' => $hubs,
        ]);
    }

    /**
     * GET /api/weather/voyage
     * Computes in-transit telemetry between two ports/hubs across modes (SEA, AIR, ROAD).
     */
    public function voyage(Request $request)
    {
        $orig = $request->query('origin', 'IDTPP');
        $dest = $request->query('destination', 'USLAX');
        $mode = $request->query('mode', 'SEA');
        $voyage = $this->weatherService->getVoyageWeather($orig, $dest, $mode);

        return response()->json([
            'status' => 'success',
            'voyage' => $voyage,
        ]);
    }

    /**
     * GET /api/weather/shipments/{shipment}
     * Computes in-transit weather telemetry across countries for a specific cargo shipment.
     */
    public function shipmentWeather(Shipment $shipment)
    {
        $shipment->loadMissing(['origin', 'destination', 'carrier', 'customer']);
        $voyage = $this->weatherService->getShipmentVoyageWeather($shipment);

        return response()->json([
            'status' => 'success',
            'shipment_id' => $shipment->id,
            'shipment_number' => $shipment->shipment_number,
            'voyage' => $voyage,
        ]);
    }

    /**
     * GET /api/weather/search
     * Search ports or coastal cities and return their live weather metrics.
     */
    public function search(Request $request)
    {
        $query = (string) $request->query('q', $request->query('search', ''));
        if (trim($query) === '') {
            return response()->json([
                'status' => 'success',
                'query' => '',
                'results' => [],
            ]);
        }

        $results = $this->weatherService->searchWeather($query);

        return response()->json([
            'status' => 'success',
            'query' => $query,
            'total' => count($results),
            'results' => $results,
        ]);
    }

    /**
     * GET /api/weather/overview
     * Returns high-level global maritime meteorological summary.
     */
    public function overview()
    {
        return response()->json($this->weatherService->getWeatherOverview());
    }
}

