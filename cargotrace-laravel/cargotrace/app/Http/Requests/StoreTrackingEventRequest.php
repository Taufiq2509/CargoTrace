<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrackingEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('addTracking', $this->route('shipment'));
    }

    public function rules(): array
    {
        return [
            'event_time' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string'],
            'is_exception' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Timeline consistency: a new event cannot be dated before the shipment's
     * most recent event — tracking is historical and strictly chronological.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $shipment = $this->route('shipment');
            $last = $shipment->trackingEvents()->orderByDesc('event_time')->first();

            if ($last && $this->date('event_time')?->lt($last->event_time)) {
                $validator->errors()->add('event_time', 'Event time cannot be earlier than the most recent tracking event.');
            }
        });
    }
}
