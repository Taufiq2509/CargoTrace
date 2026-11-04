<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Recalculate delay flags for a shipment given an estimated arrival time.
     * Deterministic rule set (no AI/ML, per the brief):
     *
     *  1. If estimated_arrival > expected_arrival -> is_delayed = true.
     *  2. delay_minutes = difference between the two.
     *  3. Severity bands are derived from config('cargotrace.delay_threshold_hours')
     *     (Group A = 12h):
     *       LOW      : 0h  < delay <= threshold/2   (Group A: 0-6h)
     *       MEDIUM   : threshold/2 < delay <= threshold (Group A: 6-12h)
     *       HIGH     : delay > threshold            (Group A: >12h)
     */
    public function recalculate(Shipment $shipment, ?Carbon $estimatedArrival = null): Shipment
    {
        $estimatedArrival = $estimatedArrival ?? $shipment->estimated_arrival ?? $shipment->expected_arrival;
        $expected = Carbon::parse($shipment->expected_arrival);
        $estimated = Carbon::parse($estimatedArrival);

        $isDelayed = $estimated->greaterThan($expected);
        $delayMinutes = $isDelayed ? $expected->diffInMinutes($estimated) : 0;
        $severity = $isDelayed ? $this->severityFor($delayMinutes) : null;

        $shipment->update([
            'estimated_arrival' => $estimated,
            'is_delayed' => $isDelayed,
            'delay_minutes' => $delayMinutes,
            'delay_severity' => $severity,
        ]);

        return $shipment->fresh();
    }

    public function severityFor(int $delayMinutes): string
    {
        $thresholdMinutes = (int) config('cargotrace.delay_threshold_hours') * 60;
        $halfThreshold = intdiv($thresholdMinutes, 2);

        return match (true) {
            $delayMinutes > $thresholdMinutes => 'HIGH',
            $delayMinutes > $halfThreshold => 'MEDIUM',
            default => 'LOW',
        };
    }

    public function thresholdHours(): int
    {
        return (int) config('cargotrace.delay_threshold_hours');
    }
}
