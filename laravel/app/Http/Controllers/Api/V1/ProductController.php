<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use App\Http\Resources\V1\ProductResource;
use App\Http\Filters\V1\ProductFilter;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\ReplaceProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;

class ProductController extends APIController
{
    // GET /api/v1/products
    public function index(ProductFilter $filters)
    {
        return ProductResource::collection(
            Product::filter($filters)->paginate()
        );
    }

    // GET /api/v1/products/{product}
    public function show(Product $product)
    {
        if ($this->include('author')) {
            return new ProductResource(
                $product->load('author')
            );
        }

        return new ProductResource($product);
    }

    public function store(StoreProductRequest $request)
    {
        if (! $this->isAble('store', Product::class)) {
            return $this->notAuthorized('You are not authorized to create that resource.');
        }

        return new ProductResource(Product::create($request->mappedAttributes()));
    }

    /**
     * DELETE /api/v1/products/{product}
     * Deletes the product. A missing product never reaches this method: Laravel answers 404.
     */
    public function destroy(Product $product)
    {
        if (! $this->isAble('delete', $product)) {
            return $this->notAuthorized('You are not authorized to delete that resource.');
        }

        $product->delete();

        return $this->ok('Product successfully deleted');
    }

    /**
     * PUT /api/v1/products/{product}
     * Replaces the whole product: every field must be sent (see ReplaceProductRequest).
     */
    public function replace(ReplaceProductRequest $request, Product $product)
    {
        if (! $this->isAble('replace', $product)) {
            return $this->notAuthorized('You are not authorized to replace that resource.');
        }

        $product->update($request->mappedAttributes());

        return new ProductResource($product);
    }

    /**
     * PATCH /api/v1/products/{product}
     * Updates only the fields that were sent, but only if the policy allows it.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        // Ask ProductPolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
}
