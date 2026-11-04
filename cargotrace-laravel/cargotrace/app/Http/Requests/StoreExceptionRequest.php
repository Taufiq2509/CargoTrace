<?php

namespace App\Http\Requests;

use App\Models\ShipmentException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageExceptions', $this->route('shipment'));
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(ShipmentException::TYPES)],
            'severity' => ['required', Rule::in(['LOW', 'MEDIUM', 'HIGH'])],
            'description' => ['nullable', 'string'],
            'detected_at' => ['nullable', 'date'],
        ];
    }
}
