<?php

namespace App\Http\Controllers;

use App\Services\WorkOrderSearchService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WorkOrderSearchController extends Controller
{
    protected WorkOrderSearchService $searchService;

    public function __construct(WorkOrderSearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = $this->searchService->search($query);
        
        return response()->json($results);
    }
}
