<?php

namespace App\JsonApi\V1\Recipes;

use App\Models\Recipe;
use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Eloquent\BelongsTo;
use CloudCreativity\LaravelJsonApi\Eloquent\BelongsToMany;
use CloudCreativity\LaravelJsonApi\Eloquent\HasMany;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RecipeAdapter extends AbstractAdapter
{
    /**
     * Mapping of JSON API attribute field names to model keys.
     *
     * @var array
     */
    protected $attributes = [
        'title' => 'title',
        'description' => 'description',
        'instructions' => 'instructions',
        'ingredients' => 'ingredients',
        'prep-time' => 'prep_time',
        'cook-time' => 'cook_time',
        'servings' => 'servings',
        'difficulty' => 'difficulty',
        'cuisine' => 'cuisine',
        'calories' => 'calories',
        'protein' => 'protein',
        'carbs' => 'carbs',
        'fat' => 'fat',
        'fiber' => 'fiber',
        'sugar' => 'sugar',
        'sodium' => 'sodium',
        'is-published' => 'is_published',
        'is-approved' => 'is_approved',
        'approved-at' => 'approved_at',
    ];

    /**
     * @param StandardStrategy $paging
     */
    public function __construct(StandardStrategy $paging)
    {
        parent::__construct(new Recipe(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        if ($filters->has('cuisine')) {
            $query->where('cuisine', $filters->get('cuisine'));
        }

        if ($filters->has('difficulty')) {
            $query->where('difficulty', $filters->get('difficulty'));
        }

        if ($filters->has('is-published')) {
            $query->where('is_published', $filters->get('is-published'));
        }

        if ($filters->has('is-approved')) {
            $query->where('is_approved', $filters->get('is-approved'));
        }

        if ($filters->has('user-id')) {
            $query->where('user_id', $filters->get('user-id'));
        }
    }

    /**
     * @return BelongsTo
     */
    protected function user(): BelongsTo
    {
        return $this->belongsTo();
    }

    /**
     * @return BelongsTo
     */
    protected function approver(): BelongsTo
    {
        return $this->belongsTo();
    }

    /**
     * @return BelongsToMany
     */
    protected function tags(): BelongsToMany
    {
        return $this->belongsToMany();
    }

    /**
     * @return HasMany
     */
    protected function ratings(): HasMany
    {
        return $this->hasMany();
    }
}

