<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Search recipes with search-as-you-type functionality
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $limit = min((int) $request->get('limit', 10), 50);

        if (empty($query)) {
            return response()->json([
                'data' => [],
                'meta' => [
                    'query' => $query,
                    'total' => 0,
                ],
            ]);
        }

        $results = Recipe::search($query)
            ->where('is_published', true)
            ->where('is_approved', true)
            ->take($limit)
            ->get();

        return response()->json([
            'data' => $results->map(function ($recipe) {
                return [
                    'id' => $recipe->id,
                    'type' => 'recipes',
                    'attributes' => [
                        'title' => $recipe->title,
                        'description' => $recipe->description,
                        'cuisine' => $recipe->cuisine,
                        'difficulty' => $recipe->difficulty,
                        'average-rating' => $recipe->average_rating,
                        'image' => $recipe->getFirstMediaUrl('images', 'thumb'),
                    ],
                ];
            }),
            'meta' => [
                'query' => $query,
                'total' => $results->count(),
            ],
        ]);
    }

    /**
     * Advanced search with filters
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function advancedSearch(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $filters = $request->get('filters', []);
        $page = max(1, (int) $request->get('page', 1));
        $perPage = min((int) $request->get('per_page', 15), 50);

        $builder = Recipe::search($query)
            ->where('is_published', true)
            ->where('is_approved', true);

        // Apply filters
        if (isset($filters['cuisine'])) {
            $builder->where('cuisine', $filters['cuisine']);
        }

        if (isset($filters['difficulty'])) {
            $builder->where('difficulty', $filters['difficulty']);
        }

        $results = $builder->paginate($perPage, 'page', $page);

        return response()->json([
            'data' => $results->items(),
            'meta' => [
                'current_page' => $results->currentPage(),
                'per_page' => $results->perPage(),
                'total' => $results->total(),
                'last_page' => $results->lastPage(),
            ],
        ]);
    }
}

