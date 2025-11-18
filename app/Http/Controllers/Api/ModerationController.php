<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModerationController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->isModerator()) {
                abort(403, 'Unauthorized. Moderator access required.');
            }
            return $next($request);
        });
    }

    /**
     * Get pending recipes for moderation
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function pendingRecipes(Request $request): JsonResponse
    {
        $recipes = Recipe::where('is_published', true)
            ->where('is_approved', false)
            ->with(['user', 'tags'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => $recipes->items(),
            'meta' => [
                'current_page' => $recipes->currentPage(),
                'per_page' => $recipes->perPage(),
                'total' => $recipes->total(),
                'last_page' => $recipes->lastPage(),
            ],
        ]);
    }

    /**
     * Approve a recipe
     *
     * @param Request $request
     * @param Recipe $recipe
     * @return JsonResponse
     */
    public function approveRecipe(Request $request, Recipe $recipe): JsonResponse
    {
        $recipe->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Recipe approved successfully',
            'data' => $recipe->load(['user', 'tags', 'approver']),
        ]);
    }

    /**
     * Reject a recipe
     *
     * @param Request $request
     * @param Recipe $recipe
     * @return JsonResponse
     */
    public function rejectRecipe(Request $request, Recipe $recipe): JsonResponse
    {
        $recipe->update([
            'is_approved' => false,
            'is_published' => false,
        ]);

        return response()->json([
            'message' => 'Recipe rejected successfully',
            'data' => $recipe->load(['user', 'tags']),
        ]);
    }

    /**
     * Get all recipes (moderator view)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function allRecipes(Request $request): JsonResponse
    {
        $query = Recipe::with(['user', 'tags', 'ratings']);

        if ($request->has('status')) {
            switch ($request->get('status')) {
                case 'pending':
                    $query->where('is_published', true)->where('is_approved', false);
                    break;
                case 'approved':
                    $query->where('is_approved', true);
                    break;
                case 'rejected':
                    $query->where('is_published', false);
                    break;
            }
        }

        $recipes = $query->latest()->paginate(15);

        return response()->json([
            'data' => $recipes->items(),
            'meta' => [
                'current_page' => $recipes->currentPage(),
                'per_page' => $recipes->perPage(),
                'total' => $recipes->total(),
                'last_page' => $recipes->lastPage(),
            ],
        ]);
    }
}

