<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

/**
 * Base class for version 1 API controllers.
 * Shared helpers live here.
 */
class APIController extends Controller
{
    /**
     * Check whether the client requested a relationship.
     *
     * Example:
     * /products?include=author
     */
    public function include(string $relationship): bool
    {
        // Read the include query parameter
        $param = request()->get('include');

        if (! isset($param)) {
            return false;
        }

        // Support comma-separated relationships
        $includeValues = explode(',', strtolower($param));

        return in_array(strtolower($relationship), $includeValues);
    }
}
