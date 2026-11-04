<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Http\Resources\ExceptionResource;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    public function __construct(private readonly ExceptionService $exceptionService) {}

    /**
     * GET /api/exceptions
     * Fleet-wide exception list (for the Exceptions page). Customers only
     * ever see exceptions on their own shipments.
     */
    public function indexAll(Request $request)
    {
        $user = $request->user();

        $query = ShipmentException::query()->with(['reporter', 'shipment']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', fn ($s) => $s->where('customer_id', $user->id));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        if ($severity = $request->query('severity')) {
            $query->where('severity', $severity);
        }

        $exceptions = $query->orderByDesc('detected_at')->paginate((int) $request->query('per_page', 15));

        return ExceptionResource::collection($exceptions);
    }

    /** GET /api/shipments/{id}/exceptions */
    public function index(Request $request, Shipment $shipment)
    {
        $this->authorize('view', $shipment);

        return ExceptionResource::collection(
            $shipment->exceptions()->with('reporter')->orderByDesc('detected_at')->get()
        );
    }

    /** POST /api/shipments/{id}/exceptions */
    public function store(StoreExceptionRequest $request, Shipment $shipment)
    {
        $exception = $this->exceptionService->report($shipment, $request->validated(), $request->user());

        return new ExceptionResource($exception->load('reporter'));
    }

    /** PATCH /api/exceptions/{id} */
    public function update(UpdateExceptionRequest $request, ShipmentException $exception)
    {
        $exception = $this->exceptionService->updateStatus(
            $exception, $request->input('status'), $request->user(), $request->input('note')
        );

        return new ExceptionResource($exception->load('reporter'));
    }
}
