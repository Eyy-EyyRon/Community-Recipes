<?php

namespace App\JsonApi\V1\Recipes;

use CloudCreativity\LaravelJsonApi\Contracts\Validators\RelationshipsValidatorInterface;
use CloudCreativity\LaravelJsonApi\Rules\HasOne;
use CloudCreativity\LaravelJsonApi\Rules\HasMany;
use CloudCreativity\LaravelJsonApi\Validation\AbstractValidators;

class RecipeRequest extends AbstractValidators
{
    /**
     * The include paths a client is allowed to request.
     *
     * @var string[]|null
     *      the allowed paths, an empty array for none allowed, or null to allow all paths.
     */
    protected $allowedIncludePaths = [
        'user',
        'tags',
        'ratings',
        'approver',
    ];

    /**
     * The sort field names a client is allowed send.
     *
     * @var string[]|null
     *      the allowed fields, an empty array for none allowed, or null to allow all fields.
     */
    protected $allowedSortParameters = [
        'created-at',
        'title',
        'average-rating',
    ];

    /**
     * The filters a client is allowed to match against.
     *
     * @var string[]|null
     *      the allowed filters, an empty array for none allowed, or null to allow all filters.
     */
    protected $allowedFilteringParameters = [
        'cuisine',
        'difficulty',
        'is-published',
        'is-approved',
        'user-id',
    ];

    /**
     * Get resource validation rules.
     *
     * @param mixed|null $record
     *      the record being updated, or null if it is a create request.
     * @return array
     */
    protected function rules($record = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions' => ['required', 'string'],
            'ingredients' => ['required', 'array'],
            'prep-time' => ['nullable', 'integer', 'min:0'],
            'cook-time' => ['nullable', 'integer', 'min:0'],
            'servings' => ['nullable', 'integer', 'min:1'],
            'difficulty' => ['nullable', 'string', 'in:easy,medium,hard'],
            'cuisine' => ['nullable', 'string', 'max:255'],
            'calories' => ['nullable', 'numeric', 'min:0'],
            'protein' => ['nullable', 'numeric', 'min:0'],
            'carbs' => ['nullable', 'numeric', 'min:0'],
            'fat' => ['nullable', 'numeric', 'min:0'],
            'fiber' => ['nullable', 'numeric', 'min:0'],
            'sugar' => ['nullable', 'numeric', 'min:0'],
            'sodium' => ['nullable', 'numeric', 'min:0'],
            'is-published' => ['sometimes', 'boolean'],
            'is-approved' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get query parameter validation rules.
     *
     * @return array
     */
    protected function queryRules(): array
    {
        return [
            'page.number' => 'filled|integer|min:1',
            'page.size' => 'filled|integer|between:1,100',
        ];
    }

    /**
     * @param RelationshipsValidatorInterface $relationships
     * @param mixed|null $record
     * @return void
     */
    protected function validateRelationships(RelationshipsValidatorInterface $relationships, $record = null): void
    {
        $relationships->hasOne('user', new HasOne('users'), isRequired: !$record);
        $relationships->hasMany('tags', new HasMany('tags'), isRequired: false);
    }
}

