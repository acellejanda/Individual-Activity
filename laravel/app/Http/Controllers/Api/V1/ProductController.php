<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\V1\ProductResource;

class ProductController extends Controller
{
    // Get all products (15 per page)
    public function index()
    {
        return ProductResource::collection(
            Product::paginate(15)
        );
    }

    // Get a single product
    public function show(Product $product)
    {
        return new ProductResource($product);
    }
}
