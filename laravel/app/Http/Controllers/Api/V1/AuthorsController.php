<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends APIController
{
   
public function index()
{
        // Load products only when requested
        if ($this->include('products')) {
            return UserResource::collection(
                User::has('products')
                    ->with('products')
                    ->paginate()
            );
        }

        return UserResource::collection(
            User::has('products')->paginate()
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
