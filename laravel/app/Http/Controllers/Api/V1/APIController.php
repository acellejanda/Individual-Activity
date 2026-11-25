<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

/**
 * Base class for version 1 API controllers.
 * Shared helpers live here.
 */
class APIController extends Controller
{
    // Gives every controller that extends this class the ok(), success() and error() helpers
    use ApiResponses;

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
