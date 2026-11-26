<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\TransitionShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Services\EtaService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly EtaService $etaService,
    ) {}

    /**
     * GET /api/shipments
     * Server-side search, filter, sort and pagination. Customers only ever
     * see their own shipments — enforced here, not just hidden on the frontend.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::query()
            ->with(['customer', 'carrier', 'origin', 'destination'])
            ->withCount('openExceptions');

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($search = $request->query('search')) {
            $query->where('shipment_number', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            $query->where('current_status', $status);
        }

        if ($carrierId = $request->query('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        if ($originId = $request->query('origin_location_id')) {
            $query->where('origin_location_id', $originId);
        }

        if ($destinationId = $request->query('destination_location_id')) {
            $query->where('destination_location_id', $destinationId);
        }

        if ($transportMode = $request->query('transport_mode')) {
            $query->where('transport_mode', strtoupper($transportMode));
        }

        if ($cargoCategory = $request->query('cargo_category')) {
            $query->where('cargo_category', strtoupper($cargoCategory));
        }

        if ($request->boolean('delayed_only')) {
            $query->where('is_delayed', true);
        }

        if ($from = $request->query('date_from')) {
            $query->whereDate('expected_departure', '>=', $from);
        }

        if ($to = $request->query('date_to')) {
            $query->whereDate('expected_arrival', '<=', $to);
        }

        $sortBy = in_array($request->query('sort_by'), [
            'created_at', 'expected_arrival', 'expected_departure', 'current_status', 'shipment_number',
        ]) ? $request->query('sort_by') : 'created_at';
        $sortDir = $request->query('sort_dir') === 'asc' ? 'asc' : 'desc';

        $shipments = $query->orderBy($sortBy, $sortDir)
            ->paginate((int) $request->query('per_page', 15));

        return ShipmentResource::collection($shipments);
    }

    public function store(StoreShipmentRequest $request)
    {
        $shipment = $this->shipmentService->create($request->validated(), $request->user());

        foreach ($request->input('items', []) as $item) {
            $shipment->items()->create($item);
        }

        return new ShipmentResource($shipment->load(['customer', 'carrier', 'origin', 'destination', 'items']));
    }

    public function show(Request $request, Shipment $shipment)
    {
        $this->authorize('view', $shipment);

        return new ShipmentResource(
            $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items'])->loadCount('openExceptions')
        );
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment)
    {
        $data = $request->validated();
        $estimatedArrival = $data['estimated_arrival'] ?? null;
        unset($data['estimated_arrival']);

        $shipment = $this->shipmentService->update($shipment, $data, $request->user());

        if ($estimatedArrival) {
            $shipment = $this->etaService->recalculate($shipment, \Carbon\Carbon::parse($estimatedArrival));
        }

        return new ShipmentResource($shipment->load(['customer', 'carrier', 'origin', 'destination']));
    }

    public function destroy(Request $request, Shipment $shipment)
    {
        $this->authorize('delete', $shipment);

        $shipment->delete();

        return response()->json(null, 204);
    }

    /** PATCH /api/shipments/{id}/status — the only way a status changes. */
    public function transition(TransitionShipmentRequest $request, Shipment $shipment)
    {
        $shipment = $this->shipmentService->transition(
            $shipment,
            $request->input('status'),
            $request->user(),
            $request->input('note'),
            $request->only(['location_id', 'latitude', 'longitude']),
        );

        return new ShipmentResource($shipment->load(['customer', 'carrier', 'origin', 'destination']));
    }
}
