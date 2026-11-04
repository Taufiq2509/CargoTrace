<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService $newsService,
    ) {}

    public function latest(Request $request)
    {
        $scope = $request->query('scope', $request->query('type', 'all'));
        $limit = (int) $request->query('limit', 20);
        $refresh = $request->boolean('refresh');
        if ($refresh) {
            $this->newsService->clearCache();
        }
        return response()->json($this->newsService->getLatestNews($scope, $limit, $refresh));
    }

    public function global(Request $request)
    {
        $limit = (int) $request->query('limit', 15);
        $refresh = $request->boolean('refresh');
        if ($refresh) {
            $this->newsService->clearCache();
        }
        return response()->json($this->newsService->getLatestNews('global', $limit, $refresh));
    }

    public function national(Request $request)
    {
        $limit = (int) $request->query('limit', 15);
        $refresh = $request->boolean('refresh');
        if ($refresh) {
            $this->newsService->clearCache();
        }
        return response()->json($this->newsService->getLatestNews('national', $limit, $refresh));
    }
}
