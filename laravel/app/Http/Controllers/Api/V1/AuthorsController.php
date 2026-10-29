<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends Controller
{
    // Get authors with at least one product
    public function index()
    {
        return UserResource::collection(
            User::has('products')->paginate(15)
        );
    }

    // Get one author
    public function show(User $author)
    {
        return new UserResource($author);
    }
}
