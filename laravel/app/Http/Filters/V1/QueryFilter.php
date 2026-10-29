<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Base class for every filter.
 * Converts query parameters into query conditions.
 */
abstract class QueryFilter
{
    // Eloquent query being built
    protected Builder $builder;

    // Incoming request
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Apply matching filters from the URL.
     */
    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->all() as $key => $value) {
            // Ignore internal methods and unsupported parameters
            if (
                $key !== 'apply' &&
                ! str_starts_with($key, '__') &&
                method_exists($this, $key)
            ) {
                $this->$key($value);
            }
        }

        return $builder;
    }
}
