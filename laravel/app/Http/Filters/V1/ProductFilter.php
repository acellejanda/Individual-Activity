<?php

namespace App\Http\Filters\V1;

/**
 * Filters allowed on the products endpoints.
 */
class ProductFilter extends QueryFilter
{
    // The columns clients may sort products by
    protected array $sortable = [
        'product',
        'status',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * Filter by creation date.
     * Example: ?createdAt=2026-08-19
     * Example: ?createdAt=2026-08-01,2026-08-31
     */
    public function createdAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('created_at', $dates);
        }

        return $this->builder->whereDate('created_at', $value);
    }

    /**
     * Filter by update date.
     */
    public function updatedAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('updated_at', $dates);
        }

        return $this->builder->whereDate('updated_at', $value);
    }

    /**
     * Include the author relationship.
     * Example: ?include=author
     */
    public function include($value)
    {
        $allowed = array_intersect(
            explode(',', $value),
            ['author']
        );

        return $this->builder->with($allowed);
    }

    /**
     * Filter by product status.
     * Example: ?status=A
     * Example: ?status=A,H
     */
    public function status($value)
    {
        return $this->builder->whereIn(
            'status',
            explode(',', $value)
        );
    }

    /**
     * Filter by product name.
     * Example: ?product=*phone*
     */
    public function product($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where(
            'product',
            'like',
            $likeStr
        );
    }
}
