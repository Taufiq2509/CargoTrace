<?php

namespace App\Http\Requests;

use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransitionShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('shipment'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP,
                Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED,
                Shipment::STATUS_CANCELLED,
            ])],
            'note' => ['nullable', 'string'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }
}
