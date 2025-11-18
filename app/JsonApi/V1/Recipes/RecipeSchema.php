<?php

namespace App\JsonApi\V1\Recipes;

use App\Models\Recipe;
use CloudCreativity\LaravelJsonApi\Schema\SchemaProvider;

class RecipeSchema extends SchemaProvider
{
    /**
     * @var string
     */
    protected string $resourceType = 'recipes';

    /**
     * @param Recipe $resource
     * @return string
     */
    public function getId($resource): string
    {
        return (string) $resource->getRouteKey();
    }

    /**
     * @param Recipe $resource
     * @return array
     */
    public function getAttributes($resource): array
    {
        return [
            'title' => $resource->title,
            'description' => $resource->description,
            'instructions' => $resource->instructions,
            'ingredients' => $resource->ingredients,
            'prep-time' => $resource->prep_time,
            'cook-time' => $resource->cook_time,
            'servings' => $resource->servings,
            'difficulty' => $resource->difficulty,
            'cuisine' => $resource->cuisine,
            'calories' => $resource->calories,
            'protein' => $resource->protein,
            'carbs' => $resource->carbs,
            'fat' => $resource->fat,
            'fiber' => $resource->fiber,
            'sugar' => $resource->sugar,
            'sodium' => $resource->sodium,
            'is-published' => $resource->is_published,
            'is-approved' => $resource->is_approved,
            'approved-at' => $resource->approved_at?->toIso8601String(),
            'average-rating' => $resource->average_rating,
            'ratings-count' => $resource->ratings_count,
            'created-at' => $resource->created_at->toIso8601String(),
            'updated-at' => $resource->updated_at->toIso8601String(),
            'images' => $resource->getMedia('images')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'thumb' => $media->getUrl('thumb'),
                    'preview' => $media->getUrl('preview'),
                ];
            }),
        ];
    }

    /**
     * @param object $resource
     * @param bool $isPrimary
     * @param array $includeRelationships
     * @return array
     */
    public function getRelationships($resource, $isPrimary, array $includeRelationships): array
    {
        return [
            'user' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'tags' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'ratings' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'approver' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
        ];
    }
}

