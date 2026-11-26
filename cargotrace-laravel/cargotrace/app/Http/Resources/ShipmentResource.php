<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_number' => $this->shipment_number,
            'customer' => [
                'id' => $this->customer?->id,
                'name' => $this->customer?->name,
            ],
            'carrier' => [
                'id' => $this->carrier?->id,
                'name' => $this->carrier?->name,
                'code' => $this->carrier?->code,
            ],
            'origin' => $this->origin,
            'destination' => $this->destination,
            'cargo_type' => $this->cargo_type,
            'transport_mode' => $this->transport_mode ?? 'SEA',
            'cargo_category' => $this->cargo_category ?? 'AUTOMOTIVE',
            'vehicle_identifier' => $this->vehicle_identifier,
            'mode_meta' => match ($this->transport_mode) {
                'AIR' => ['icon' => '✈️', 'label' => 'Kargo Pesawat (Air Freight)', 'color' => 'purple', 'bg' => 'bg-purple-100 text-purple-700'],
                'ROAD' => ['icon' => '🚛', 'label' => 'Kargo Truk Darat (Trucking)', 'color' => 'amber', 'bg' => 'bg-amber-100 text-amber-700'],
                default => ['icon' => '🚢', 'label' => 'Kargo Kapal Laut (Ocean Freight)', 'color' => 'sky', 'bg' => 'bg-sky-100 text-sky-700'],
            },
            'weight_kg' => $this->weight_kg,
            'volume_cbm' => $this->volume_cbm,
            'expected_departure' => $this->expected_departure,
            'expected_arrival' => $this->expected_arrival,
            'estimated_arrival' => $this->estimated_arrival,
            'current_status' => $this->current_status,
            'is_delayed' => (bool) $this->is_delayed,
            'delay_minutes' => $this->delay_minutes,
            'delay_severity' => $this->delay_severity,
            'open_exceptions_count' => $this->whenCounted('openExceptions'),
            'items' => ShipmentItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
