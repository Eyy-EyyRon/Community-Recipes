<?php

namespace App\JsonApi\V1\Ratings;

use App\Models\Rating;
use CloudCreativity\LaravelJsonApi\Schema\SchemaProvider;

class RatingSchema extends SchemaProvider
{
    /**
     * @var string
     */
    protected string $resourceType = 'ratings';

    /**
     * @param Rating $resource
     * @return string
     */
    public function getId($resource): string
    {
        return (string) $resource->getRouteKey();
    }

    /**
     * @param Rating $resource
     * @return array
     */
    public function getAttributes($resource): array
    {
        return [
            'rating' => $resource->rating,
            'comment' => $resource->comment,
            'created-at' => $resource->created_at->toIso8601String(),
            'updated-at' => $resource->updated_at->toIso8601String(),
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
            'recipe' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'user' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
        ];
    }
}

