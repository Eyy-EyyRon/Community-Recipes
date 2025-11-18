<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * Store a newly created recipe with media upload
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'required|string',
            'ingredients' => 'required|array',
            'ingredients.*' => 'string',
            'prep_time' => 'nullable|integer|min:0',
            'cook_time' => 'nullable|integer|min:0',
            'servings' => 'nullable|integer|min:1',
            'difficulty' => 'nullable|string|in:easy,medium,hard',
            'cuisine' => 'nullable|string|max:255',
            'calories' => 'nullable|numeric|min:0',
            'protein' => 'nullable|numeric|min:0',
            'carbs' => 'nullable|numeric|min:0',
            'fat' => 'nullable|numeric|min:0',
            'fiber' => 'nullable|numeric|min:0',
            'sugar' => 'nullable|numeric|min:0',
            'sodium' => 'nullable|numeric|min:0',
            'is_published' => 'sometimes|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,webp|max:2048',
        ]);

        $recipe = Recipe::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'instructions' => $validated['instructions'],
            'ingredients' => $validated['ingredients'],
            'prep_time' => $validated['prep_time'] ?? null,
            'cook_time' => $validated['cook_time'] ?? null,
            'servings' => $validated['servings'] ?? null,
            'difficulty' => $validated['difficulty'] ?? null,
            'cuisine' => $validated['cuisine'] ?? null,
            'calories' => $validated['calories'] ?? null,
            'protein' => $validated['protein'] ?? null,
            'carbs' => $validated['carbs'] ?? null,
            'fat' => $validated['fat'] ?? null,
            'fiber' => $validated['fiber'] ?? null,
            'sugar' => $validated['sugar'] ?? null,
            'sodium' => $validated['sodium'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        // Attach tags
        if (isset($validated['tags'])) {
            $recipe->tags()->attach($validated['tags']);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $recipe->addMediaFromRequest('image')
                ->toMediaCollection('images');
        }

        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $recipe->addMedia($file)
                    ->toMediaCollection('gallery');
            }
        }

        return response()->json([
            'message' => 'Recipe created successfully',
            'data' => $recipe->load(['user', 'tags', 'media']),
        ], 201);
    }

    /**
     * Update a recipe
     *
     * @param Request $request
     * @param Recipe $recipe
     * @return JsonResponse
     */
    public function update(Request $request, Recipe $recipe): JsonResponse
    {
        // Check if user owns the recipe or is a moderator
        if ($recipe->user_id !== Auth::id() && !Auth::user()->isModerator()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'sometimes|string',
            'ingredients' => 'sometimes|array',
            'ingredients.*' => 'string',
            'prep_time' => 'nullable|integer|min:0',
            'cook_time' => 'nullable|integer|min:0',
            'servings' => 'nullable|integer|min:1',
            'difficulty' => 'nullable|string|in:easy,medium,hard',
            'cuisine' => 'nullable|string|max:255',
            'calories' => 'nullable|numeric|min:0',
            'protein' => 'nullable|numeric|min:0',
            'carbs' => 'nullable|numeric|min:0',
            'fat' => 'nullable|numeric|min:0',
            'fiber' => 'nullable|numeric|min:0',
            'sugar' => 'nullable|numeric|min:0',
            'sodium' => 'nullable|numeric|min:0',
            'is_published' => 'sometimes|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $recipe->update($validated);

        // Sync tags
        if (isset($validated['tags'])) {
            $recipe->tags()->sync($validated['tags']);
        }

        return response()->json([
            'message' => 'Recipe updated successfully',
            'data' => $recipe->load(['user', 'tags', 'media']),
        ]);
    }
}

