<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'event_time' => $this->event_time,
            'location' => $this->whenLoaded('location'),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'description' => $this->description,
            'is_exception' => (bool) $this->is_exception,
            'created_by' => $this->whenLoaded('creator', fn () => $this->creator->name),
        ];
    }
}
