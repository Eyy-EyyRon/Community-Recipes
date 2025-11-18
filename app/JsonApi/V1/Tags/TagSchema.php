<?php

namespace App\JsonApi\V1\Tags;

use App\Models\Tag;
use CloudCreativity\LaravelJsonApi\Schema\SchemaProvider;

class TagSchema extends SchemaProvider
{
    /**
     * @var string
     */
    protected string $resourceType = 'tags';

    /**
     * @param Tag $resource
     * @return string
     */
    public function getId($resource): string
    {
        return (string) $resource->getRouteKey();
    }

    /**
     * @param Tag $resource
     * @return array
     */
    public function getAttributes($resource): array
    {
        return [
            'name' => $resource->name,
            'slug' => $resource->slug,
            'description' => $resource->description,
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
            'recipes' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
        ];
    }
}

