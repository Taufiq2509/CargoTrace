<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PortService;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function __construct(
        private readonly PortService $portService,
    ) {}

    /**
     * GET /api/ports
     * Return all world seaports across all 6 continents with accurate
     * UN/LOCODE, coordinates, maritime weather, and active shipments.
     */
    public function index(Request $request)
    {
        $ports = $this->portService->getAllWorldPorts();

        if ($continent = $request->query('continent')) {
            $ports = array_values(array_filter($ports, fn ($p) => strcasecmp($p['continent'], $continent) === 0));
        }

        if ($search = $request->query('search')) {
            $s = strtolower($search);
            $ports = array_values(array_filter($ports, function ($p) use ($s) {
                return str_contains(strtolower($p['name']), $s) ||
                       str_contains(strtolower($p['code']), $s) ||
                       str_contains(strtolower($p['city']), $s) ||
                       str_contains(strtolower($p['country']), $s);
            }));
        }

        return response()->json([
            'status' => 'success',
            'total_ports' => count($ports),
            'continents' => ['Asia', 'Europe', 'North America', 'South America', 'Africa', 'Oceania', 'Middle East'],
            'ports' => $ports,
        ]);
    }

    /**
     * GET /api/ports/online
     * Fetch raw data from GitHub / online web dataset.
     */
    public function online()
    {
        return response()->json($this->portService->fetchOnlinePorts());
    }

    /**
     * POST /api/ports/sync
     * Sync and update world ports into local database table.
     */
    public function sync()
    {
        $count = $this->portService->syncLocalPorts();

        return response()->json([
            'status' => 'success',
            'message' => "Successfully synced {$count} world seaports to local database.",
            'total_synced' => $count,
        ]);
    }
}

