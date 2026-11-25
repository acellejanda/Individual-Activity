<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Filters\V1\AuthorFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * @group Authors
 */
class AuthorsController extends APIController
{
   
    public function index(AuthorFilter $filters)
    {
        // Authors only, with the filters and sorting from the URL applied
        return UserResource::collection(
            User::has('products')->filter($filters)->paginate()
        );
    }

    public function show(User $author)
    {
        // Load products only when requested
        if ($this->include('products')) {
            return new UserResource(
                $author->load('products')
            );
        }

        return new UserResource($author);
    }

}
