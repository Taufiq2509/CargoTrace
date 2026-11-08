<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Resources\TrackingEventResource;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function __construct(private readonly TrackingService $trackingService) {}

    /** GET /api/shipments/{id}/tracking — full chronological timeline (Operator & Admin only). */
    public function index(Request $request, Shipment $shipment)
    {
        $this->authorize('viewTracking', $shipment);

        return TrackingEventResource::collection($this->trackingService->timeline($shipment));
    }

    /** POST /api/shipments/{id}/tracking — append a new event (never overwrites history). */
    public function store(StoreTrackingEventRequest $request, Shipment $shipment)
    {
        $event = $this->trackingService->recordEvent($shipment, $request->validated(), $request->user());

        return new TrackingEventResource($event->load('location'));
    }
}
