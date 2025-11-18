<?php

return [

    /*
    |--------------------------------------------------------------------------
    | JSON:API Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the JSON:API package.
    |
    */

    'default' => 'v1',

    'v1' => [
        'url-prefix' => '/api/v1',
        'supported-ext' => null,
        'use-validators' => true,
        'use-eloquent' => true,
        'resources' => [
            'recipes' => \App\JsonApi\V1\Recipes\RecipeAdapter::class,
            'tags' => \App\JsonApi\V1\Tags\TagAdapter::class,
            'ratings' => \App\JsonApi\V1\Ratings\RatingAdapter::class,
        ],
        'encoders' => [
            \App\JsonApi\V1\Recipes\RecipeSchema::class,
            \App\JsonApi\V1\Tags\TagSchema::class,
            \App\JsonApi\V1\Ratings\RatingSchema::class,
        ],
        'validators' => [
            \App\JsonApi\V1\Recipes\RecipeRequest::class,
            \App\JsonApi\V1\Tags\TagRequest::class,
            \App\JsonApi\V1\Ratings\RatingRequest::class,
        ],
    ],

];

