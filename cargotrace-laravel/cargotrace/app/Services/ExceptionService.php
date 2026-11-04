<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly NotificationService $notificationService,
        private readonly TrackingService $trackingService,
    ) {}

    public function report(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $exception = $shipment->exceptions()->create(array_merge($data, [
                'status' => $data['status'] ?? ShipmentException::STATUS_OPEN,
                'detected_at' => $data['detected_at'] ?? now(),
                'reported_by' => $actor->id,
            ]));

            // Exceptions are also visible on the shipment timeline.
            $this->trackingService->recordEvent($shipment, [
                'event_time' => $exception->detected_at,
                'description' => "Exception reported: {$exception->type} ({$exception->severity}).",
                'is_exception' => true,
            ], $actor);

            $this->auditService->log('CREATE', 'ShipmentException', $exception->id, $actor,
                "Exception {$exception->type} reported for shipment {$shipment->shipment_number}.", null, $exception->toArray());

            $this->notificationService->notify(
                $shipment->customer_id,
                'EXCEPTION_OPENED',
                'Shipment exception reported',
                "An exception ({$exception->type}) was reported for shipment {$shipment->shipment_number}.",
                $shipment,
            );

            return $exception;
        });
    }

    public function updateStatus(ShipmentException $exception, string $status, User $actor, ?string $note = null): ShipmentException
    {
        return DB::transaction(function () use ($exception, $status, $actor, $note) {
            $old = $exception->status;

            $exception->update([
                'status' => $status,
                'resolved_at' => $status === ShipmentException::STATUS_RESOLVED ? now() : $exception->resolved_at,
            ]);

            $this->auditService->log('UPDATE', 'ShipmentException', $exception->id, $actor,
                $note ?? "Exception status changed from {$old} to {$status}.",
                ['status' => $old], ['status' => $status]);

            if ($status === ShipmentException::STATUS_RESOLVED) {
                $this->notificationService->notify(
                    $exception->shipment->customer_id,
                    'EXCEPTION_RESOLVED',
                    'Shipment exception resolved',
                    "The {$exception->type} exception for shipment {$exception->shipment->shipment_number} has been resolved.",
                    $exception->shipment,
                );
            }

            return $exception->fresh();
        });
    }
}
