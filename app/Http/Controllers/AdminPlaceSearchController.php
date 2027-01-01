<?php

namespace App\Http\Controllers;

use App\Services\PlaceSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPlaceSearchController extends Controller
{
    public function __invoke(Request $request, PlaceSearchService $placeSearchService): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:160'],
        ]);

        $result = $placeSearchService->search($validated['q']);

        return response()->json($result, $result['status'] === 'unavailable' ? 503 : 200);
    }
}
