<?php

namespace App\JsonApi\V1\Tags;

use CloudCreativity\LaravelJsonApi\Validation\AbstractValidators;

class TagRequest extends AbstractValidators
{
    /**
     * The include paths a client is allowed to request.
     *
     * @var string[]|null
     */
    protected $allowedIncludePaths = [
        'recipes',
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
            'name' => ['required', 'string', 'max:255', 'unique:tags,name' . ($record ? ',' . $record->id : '')],
            'description' => ['nullable', 'string'],
        ];
    }
}

