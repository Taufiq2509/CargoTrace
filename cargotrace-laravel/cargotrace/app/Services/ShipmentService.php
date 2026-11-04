<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\User;
use App\Exceptions\InvalidStatusTransitionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentService
{
    /**
     * Allowed forward transitions. Status is never free text from the client —
     * every change goes through transition() below, which checks this map.
     */
    private const TRANSITIONS = [
        Shipment::STATUS_CREATED => [Shipment::STATUS_BOOKED, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_BOOKED => [Shipment::STATUS_PICKED_UP, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_PICKED_UP => [Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_IN_TRANSIT => [Shipment::STATUS_DELIVERED, Shipment::STATUS_CANCELLED],
        // Terminal statuses: no further transitions through the normal flow.
        Shipment::STATUS_DELIVERED => [],
        Shipment::STATUS_CANCELLED => [],
    ];

    public function __construct(
        private readonly TrackingService $trackingService,
        private readonly AuditService $auditService,
    ) {}

    public function create(array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($data, $actor) {
            $data['shipment_number'] = $data['shipment_number'] ?? $this->generateShipmentNumber();
            $data['created_by'] = $actor->id;
            $data['current_status'] = Shipment::STATUS_CREATED;

            $shipment = Shipment::create($data);

            // The CREATED status is itself the first entry in the timeline.
            $this->trackingService->recordEvent($shipment, [
                'status' => Shipment::STATUS_CREATED,
                'event_time' => now(),
                'description' => 'Shipment created.',
            ], $actor);

            $this->auditService->log('CREATE', 'Shipment', $shipment->id, $actor,
                "Shipment {$shipment->shipment_number} created.", null, $shipment->toArray());

            return $shipment;
        });
    }

    public function update(Shipment $shipment, array $data, User $actor): Shipment
    {
        // Status changes never go through here — only through transition().
        unset($data['current_status'], $data['shipment_number']);

        $old = $shipment->toArray();
        $shipment->update($data);

        $this->auditService->log('UPDATE', 'Shipment', $shipment->id, $actor,
            "Shipment {$shipment->shipment_number} updated.", $old, $shipment->fresh()->toArray());

        return $shipment->fresh();
    }

    /**
     * Validate and apply a status transition. Throws if the transition is not
     * allowed from the shipment's current status — this is the single place
     * status changes happen, so the rule can't be bypassed from the frontend.
     */
    public function transition(Shipment $shipment, string $newStatus, User $actor, ?string $note = null, ?array $location = null): Shipment
    {
        $current = $shipment->current_status;
        $allowed = self::TRANSITIONS[$current] ?? [];

        if (!in_array($newStatus, $allowed, true)) {
            throw new InvalidStatusTransitionException(
                "Cannot transition shipment from {$current} to {$newStatus}."
            );
        }

        return DB::transaction(function () use ($shipment, $newStatus, $actor, $note, $location) {
            $old = $shipment->current_status;
            $shipment->update(['current_status' => $newStatus]);

            $this->trackingService->recordEvent($shipment, array_merge([
                'status' => $newStatus,
                'event_time' => now(),
                'description' => $note ?? "Status changed to {$newStatus}.",
            ], $location ?? []), $actor);

            $this->auditService->log('STATUS_CHANGE', 'Shipment', $shipment->id, $actor,
                "Status changed from {$old} to {$newStatus}.", ['current_status' => $old], ['current_status' => $newStatus]);

            return $shipment->fresh();
        });
    }

    public function isTerminal(string $status): bool
    {
        return in_array($status, Shipment::TERMINAL_STATUSES, true);
    }

    private function generateShipmentNumber(): string
    {
        return 'CGT-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
    }
}
