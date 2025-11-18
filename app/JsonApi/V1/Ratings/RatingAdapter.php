<?php

namespace App\JsonApi\V1\Ratings;

use App\Models\Rating;
use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Eloquent\BelongsTo;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RatingAdapter extends AbstractAdapter
{
    /**
     * Mapping of JSON API attribute field names to model keys.
     *
     * @var array
     */
    protected $attributes = [
        'rating' => 'rating',
        'comment' => 'comment',
    ];

    /**
     * @param StandardStrategy $paging
     */
    public function __construct(StandardStrategy $paging)
    {
        parent::__construct(new Rating(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        if ($filters->has('recipe-id')) {
            $query->where('recipe_id', $filters->get('recipe-id'));
        }

        if ($filters->has('user-id')) {
            $query->where('user_id', $filters->get('user-id'));
        }
    }

    /**
     * @return BelongsTo
     */
    protected function recipe(): BelongsTo
    {
        return $this->belongsTo();
    }

    /**
     * @return BelongsTo
     */
    protected function user(): BelongsTo
    {
        return $this->belongsTo();
    }
}

