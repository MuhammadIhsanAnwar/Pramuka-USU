<?php

namespace App\Http\Controllers;

use App\Services\SemanticSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicSearchController extends Controller
{
    public function __invoke(Request $request, SemanticSearchService $searchService): JsonResponse
    {
        return $this->search($request, $searchService, 'public');
    }

    public function user(Request $request, SemanticSearchService $searchService): JsonResponse
    {
        return $this->search($request, $searchService, 'user');
    }

    public function admin(Request $request, SemanticSearchService $searchService): JsonResponse
    {
        return $this->search($request, $searchService, 'admin');
    }

    private function search(Request $request, SemanticSearchService $searchService, string $scope): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'q' => ['required', 'string', 'min:2', 'max:120'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'The search query is invalid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $query = $validator->validated()['q'];
        $results = $searchService->search($query, $scope, $request->user());

        return response()->json([
            'query' => $query,
            'total' => count($results),
            'results' => $results,
        ]);
    }
}
