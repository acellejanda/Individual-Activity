<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Base class for version 1 API controllers.
 * Shared helpers live here.
 */
class APIController extends Controller
{
    // Gives every controller that extends this class the ok(), success() and error() helpers
    use ApiResponses, AuthorizesRequests;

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

    /**
     * Asks the policy whether the logged-in user may do $ability on $target.
     * Returns true or false instead of throwing an exception.
     *
     * Example: isAble('update', $product) calls ProductPolicy::update()
     */
    public function isAble(string $ability, mixed $target): bool
    {
        try {
            // authorize() throws AuthorizationException when the policy says no
            $this->authorize($ability, $target);

            return true;
        } catch (AuthorizationException $e) {
            return false;
        }
    }
}
