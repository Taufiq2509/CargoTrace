<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    public function __construct(private readonly AuditService $auditService) {}

    /**
     * Append a new tracking event. Tracking events are historical: this never
     * updates or deletes an existing row, it only inserts — so the full
     * timeline (and any exception flagged along the way) is preserved.
     */
    public function recordEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $event = $shipment->trackingEvents()->create(array_merge($data, [
                'created_by' => $actor->id,
            ]));

            $this->auditService->log('CREATE', 'TrackingEvent', $event->id, $actor,
                "Tracking event added for shipment {$shipment->shipment_number}.", null, $event->toArray());

            return $event;
        });
    }

    /** Full chronological timeline for a shipment. */
    public function timeline(Shipment $shipment)
    {
        return $shipment->trackingEvents()->with(['location', 'creator'])->orderBy('event_time')->get();
    }

    /**
     * Current location = location of the most recent event that actually
     * carries a location (status-only pings without coordinates are skipped).
     */
    public function currentLocation(Shipment $shipment): ?TrackingEvent
    {
        return $shipment->trackingEvents()
            ->where(function ($q) {
                $q->whereNotNull('latitude')
                  ->orWhereNotNull('location_id');
            })
            ->orderByDesc('event_time')
            ->first();
    }
}
