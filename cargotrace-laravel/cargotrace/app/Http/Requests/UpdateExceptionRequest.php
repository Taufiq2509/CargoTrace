<?php

namespace App\Http\Requests;

use App\Models\ShipmentException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageExceptions', $this->route('exception')->shipment);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                ShipmentException::STATUS_OPEN,
                ShipmentException::STATUS_INVESTIGATING,
                ShipmentException::STATUS_RESOLVED,
            ])],
            'note' => ['nullable', 'string'],
        ];
    }
}
