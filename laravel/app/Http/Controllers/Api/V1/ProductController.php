<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\V1\ProductResource;


class ProductController extends APIController
{
    
public function index()
{
            // Load authors only when requested
            if ($this->include('author')) {
                return ProductResource::collection(
                    Product::with('author')->paginate()
                );
            }

            return ProductResource::collection(
                Product::paginate()
            );
        }

        public function show(Product $product)
        {
            // Load author only when requested
            if ($this->include('author')) {
                return new ProductResource(
                    $product->load('author')
                );
            }

            return new ProductResource($product);
        }

}
