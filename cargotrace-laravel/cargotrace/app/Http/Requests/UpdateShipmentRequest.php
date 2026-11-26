<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('shipment'));
    }

    public function rules(): array
    {
        return [
            'carrier_id' => ['sometimes', 'exists:carriers,id'],
            'origin_location_id' => ['sometimes', 'exists:locations,id'],
            'destination_location_id' => ['sometimes', 'different:origin_location_id', 'exists:locations,id'],
            'cargo_type' => ['sometimes', 'string', 'max:255'],
            'transport_mode' => ['nullable', 'string', 'in:ROAD,SEA,AIR,MULTI_MODAL'],
            'cargo_category' => ['nullable', 'string', 'in:AUTOMOTIVE,ELECTRONICS,EV_BATTERY,PRECISION_TECH'],
            'vehicle_identifier' => ['nullable', 'string', 'max:255'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'expected_departure' => ['sometimes', 'date'],
            'expected_arrival' => ['sometimes', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
        ];
    }
}
