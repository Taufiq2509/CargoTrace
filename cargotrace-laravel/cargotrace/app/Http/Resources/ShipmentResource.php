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
            'weight_kg' => $this->weight_kg,
            'volume_cbm' => $this->volume_cbm,
            'expected_departure' => $this->expected_departure,
            'expected_arrival' => $this->expected_arrival,
            'estimated_arrival' => $this->estimated_arrival,
            // Sesuai aturan: Customer tidak mengetahui status operasional kargo
            'current_status' => $request->user()?->isCustomer() ? null : $this->current_status,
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
