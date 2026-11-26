<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function index(Request $request)
    {
        $query = Carrier::query();

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%");
        }

        return $query->orderBy('name')->paginate((int) $request->query('per_page', 25));
    }

    /** Admin only — enforced by the 'role:admin' route middleware. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:carriers,code'],
            'transport_mode' => ['nullable', 'string', 'in:SEA,AIR,ROAD,MULTI_MODAL'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
        ]);

        if (empty($data['transport_mode'])) {
            $data['transport_mode'] = 'SEA';
        }

        return response()->json(Carrier::create($data), 201);
    }
}
