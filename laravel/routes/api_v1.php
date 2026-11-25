
<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserProductsController;


// Public authentication routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:api')->group(function () {

    Route::apiResource('products', ProductController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    Route::apiResource('authors', AuthorsController::class)
        ->only(['index', 'show']);

    // Products of one user: GET /users/{user}/products
    Route::apiResource('users.products', UserProductsController::class)->only(['index']);

   // Authors routes: list and show
Route::apiResource('products', ProductController::class)
    ->only(['index', 'show']);
});
