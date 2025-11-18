<?php

namespace App\JsonApi\V1\Ratings;

use CloudCreativity\LaravelJsonApi\Contracts\Validators\RelationshipsValidatorInterface;
use CloudCreativity\LaravelJsonApi\Rules\HasOne;
use CloudCreativity\LaravelJsonApi\Validation\AbstractValidators;

class RatingRequest extends AbstractValidators
{
    /**
     * The include paths a client is allowed to request.
     *
     * @var string[]|null
     */
    protected $allowedIncludePaths = [
        'recipe',
        'user',
    ];

    /**
     * Get resource validation rules.
     *
     * @param mixed|null $record
     * @return array
     */
    protected function rules($record = null): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @param RelationshipsValidatorInterface $relationships
     * @param mixed|null $record
     * @return void
     */
    protected function validateRelationships(RelationshipsValidatorInterface $relationships, $record = null): void
    {
        $relationships->hasOne('recipe', new HasOne('recipes'), isRequired: !$record);
        $relationships->hasOne('user', new HasOne('users'), isRequired: !$record);
    }
}

