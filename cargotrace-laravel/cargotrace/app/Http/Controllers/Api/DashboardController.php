<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard/summary
     * Every figure here is computed live from database queries — no static/hardcoded numbers,
     * fulfilling the UAS brief: "Dashboard harus berasal dari data database, bukan angka statis".
     *
     * - Administrator: Fleet-wide global governance overview.
     * - Logistics Operator: Operational workload (active, in-transit, delays, open exceptions).
     * - Customer: Scoped exclusively to the customer's owned shipments.
     */
    public function summary(Request $request)
    {
        $user = $request->user();
        $base = Shipment::query();

        if ($user->isCustomer()) {
            $base->where('customer_id', $user->id);
        }

        $total = (clone $base)->count();
        $inTransit = (clone $base)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count();
        $delivered = (clone $base)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $delayed = (clone $base)->where('is_delayed', true)->count();
        $booked = (clone $base)->where('current_status', Shipment::STATUS_BOOKED)->count();
        $pickedUp = (clone $base)->where('current_status', Shipment::STATUS_PICKED_UP)->count();
        $created = (clone $base)->where('current_status', Shipment::STATUS_CREATED)->count();
        $cancelled = (clone $base)->where('current_status', Shipment::STATUS_CANCELLED)->count();

        // Operational active workload (Slide 5: Operator "Lihat shipment operasional")
        $operationalShipments = (clone $base)
            ->whereIn('current_status', [Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP, Shipment::STATUS_IN_TRANSIT])
            ->count();

        $openExceptions = ShipmentException::query()
            ->where('status', '!=', 'RESOLVED')
            ->when($user->isCustomer(), fn ($q) => $q->whereHas('shipment', fn ($s) => $s->where('customer_id', $user->id)))
            ->count();

        // Status Breakdown from live records
        $byStatus = (clone $base)
            ->select('current_status', DB::raw('count(*) as total'))
            ->groupBy('current_status')
            ->pluck('total', 'current_status');

        // Shipments volume by carrier
        $byCarrier = (clone $base)
            ->join('carriers', 'carriers.id', '=', 'shipments.carrier_id')
            ->select('carriers.name as carrier', DB::raw('count(*) as total'))
            ->groupBy('carriers.name')
            ->pluck('total', 'carrier');

        // Dynamic delay rate per carrier calculated live from database
        $delayRateByCarrier = DB::table('carriers')
            ->join('shipments', 'carriers.id', '=', 'shipments.carrier_id')
            ->when($user->isCustomer(), fn ($q) => $q->where('shipments.customer_id', $user->id))
            ->select(
                'carriers.name as carrier',
                DB::raw('count(shipments.id) as total'),
                DB::raw('sum(case when shipments.is_delayed = 1 then 1 else 0 end) as delayed_total')
            )
            ->groupBy('carriers.name')
            ->get()
            ->mapWithKeys(function ($row) {
                $pct = $row->total > 0 ? (int) round(($row->delayed_total / $row->total) * 100) : 0;
                return [$row->carrier => $pct];
            });

        // Recent shipments with eager loaded relationships
        $recentShipments = (clone $base)
            ->with(['customer', 'carrier', 'origin', 'destination'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        // Live map routes: in-transit multi-modal fleet (ocean, air, road) navigating corridors
        $mapRoutes = (clone $base)
            ->with([
                'origin:id,code,name,city,country,latitude,longitude,type',
                'destination:id,code,name,city,country,latitude,longitude,type',
                'carrier:id,name,code,transport_mode',
                'customer:id,name',
            ])
            ->where('current_status', Shipment::STATUS_IN_TRANSIT)
            ->orderByDesc('is_delayed')
            ->limit(40)
            ->get([
                'id',
                'shipment_number',
                'customer_id',
                'carrier_id',
                'origin_location_id',
                'destination_location_id',
                'cargo_type',
                'transport_mode',
                'cargo_category',
                'vehicle_identifier',
                'is_delayed',
                'delay_minutes',
                'delay_severity',
                'estimated_arrival',
            ]);

        // Deterministic metrics computed from actual live data
        $delayRate = $total > 0 ? round(($delayed / $total) * 100, 1) : 0.0;
        $onTimeDeliveryRate = $total > 0 ? round((($total - $delayed) / $total) * 100, 1) : 100.0;

        return response()->json([
            'user_role' => $user->role,
            'is_admin' => $user->isAdmin(),
            'is_operator' => $user->isOperator(),
            'is_customer' => $user->isCustomer(),
            'total_shipments' => $total,
            'operational_shipments' => $operationalShipments,
            'in_transit' => $inTransit,
            'delivered' => $delivered,
            'delayed' => $delayed,
            'booked' => $booked,
            'picked_up' => $pickedUp,
            'created_count' => $created,
            'cancelled' => $cancelled,
            'delay_rate' => $delayRate,
            'on_time_delivery_rate' => $onTimeDeliveryRate,
            'open_exceptions' => $openExceptions,
            'shipments_by_status' => $byStatus,
            'shipments_by_carrier' => $byCarrier,
            'delay_rate_by_carrier' => $delayRateByCarrier,
            'delay_threshold_hours' => config('cargotrace.delay_threshold_hours', 12),
            'primary_exception' => config('cargotrace.primary_exception_type', 'CUSTOMS_HOLD'),
            'kpi' => config('cargotrace.kpi', 'on_time_delivery_rate'),
            'recent_shipments' => \App\Http\Resources\ShipmentResource::collection($recentShipments),
            'map_routes' => $mapRoutes,
        ]);
    }
}
