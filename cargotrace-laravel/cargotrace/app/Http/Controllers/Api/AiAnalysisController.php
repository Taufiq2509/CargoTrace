<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AiAnalysisService;
use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAnalysisController extends Controller
{
    public function __construct(
        private readonly AiAnalysisService $aiService,
        private readonly NewsService $newsService,
    ) {}

    /**
     * Generate deep geopolitical AI risk intelligence for an article.
     */
    public function analyze(Request $request): JsonResponse
    {
        $newsId = $request->input('news_id');
        $articleData = $request->only(['title', 'summary', 'category', 'affected_routes', 'source', 'content']);

        // If details are not provided directly, lookup from NewsService
        if (empty($articleData['title']) && !empty($newsId)) {
            $latest = $this->newsService->getLatestNews('all', 50);
            $found = collect($latest['news'] ?? [])->firstWhere('id', (int) $newsId);
            if ($found) {
                $articleData = $found;
            }
        }

        $analysis = $this->aiService->analyzeArticle($articleData);

        return response()->json($analysis);
    }

    /**
     * Ask CargoTrace AI interactive questions about geopolitical & logistics impacts.
     */
    public function ask(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|max:500',
        ]);

        $query = $request->input('query');
        $context = $request->input('context', []);

        $response = $this->aiService->askAssistant($query, is_array($context) ? $context : []);

        return response()->json($response);
    }

    /**
     * AI Exception Resolution Copilot: generates technical root causes,
     * mitigation SOP for operators, and courtesy customer communication drafts.
     */
    public function resolveException(Request $request): JsonResponse
    {
        $data = $request->all();

        if (!empty($data['exception_id'])) {
            $exception = \App\Models\ShipmentException::with(['shipment.origin', 'shipment.destination', 'shipment.items'])->find($data['exception_id']);
            if ($exception) {
                $data['type'] = $exception->type;
                $data['severity'] = $exception->severity;
                $data['description'] = $exception->description;
                $data['shipment_number'] = $exception->shipment?->shipment_number ?? 'N/A';
                $data['location_name'] = $exception->shipment?->origin?->city ?? 'Pelabuhan Transit';
                $data['cargo_type'] = $exception->shipment?->cargo_type ?? 'General Cargo';
            }
        }

        $result = $this->aiService->analyzeException($data);

        return response()->json($result);
    }

    /**
     * AI Shipment Health & Predictive Assessment.
     */
    public function assessShipment(Request $request): JsonResponse
    {
        $data = $request->all();

        if (!empty($data['shipment_id'])) {
            $shipment = \App\Models\Shipment::with(['origin', 'destination', 'carrier'])->withCount('openExceptions')->find($data['shipment_id']);
            if ($shipment) {
                $data['shipment_number'] = $shipment->shipment_number;
                $data['current_status'] = $shipment->current_status;
                $data['is_delayed'] = $shipment->is_delayed;
                $data['delay_minutes'] = $shipment->delay_minutes;
                $data['delay_severity'] = $shipment->delay_severity;
                $data['open_exceptions_count'] = $shipment->open_exceptions_count;
                $data['origin'] = $shipment->origin ? $shipment->origin->toArray() : [];
                $data['destination'] = $shipment->destination ? $shipment->destination->toArray() : [];
            }
        }

        $result = $this->aiService->analyzeShipmentHealth($data);

        return response()->json($result);
    }
}

