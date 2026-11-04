<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService,
    ) {}

    public function rates()
    {
        return response()->json($this->currencyService->getLiveRates());
    }

    public function convert(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'from' => 'required|string|size:3',
            'to' => 'required|string|size:3',
        ]);

        return response()->json(
            $this->currencyService->convert(
                (float) $validated['amount'],
                strtoupper($validated['from']),
                strtoupper($validated['to'])
            )
        );
    }
}

