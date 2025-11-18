<?php

namespace App\JsonApi\V1\Tags;

use App\Models\Tag;
use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Eloquent\BelongsToMany;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TagAdapter extends AbstractAdapter
{
    /**
     * Mapping of JSON API attribute field names to model keys.
     *
     * @var array
     */
    protected $attributes = [
        'name' => 'name',
        'slug' => 'slug',
        'description' => 'description',
    ];

    /**
     * @param StandardStrategy $paging
     */
    public function __construct(StandardStrategy $paging)
    {
        parent::__construct(new Tag(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        if ($filters->has('name')) {
            $query->where('name', 'like', '%' . $filters->get('name') . '%');
        }
    }

    /**
     * @return BelongsToMany
     */
    protected function recipes(): BelongsToMany
    {
        return $this->belongsToMany();
    }
}

