<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of POST /products and POST /users/{user}/products.
 */
class StoreProductRequest extends BaseProductRequest
{
    /**
     * Validation rules for creating a product (deny by default).
     */
    public function rules(): array
    {
        $userIdAttr = $this->routeIs('products.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $user = $this->user();
        $userRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.product' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            // Default: the author must be the logged-in user
            $userIdAttr => $user ? $userRule . '|size:' . $user->id : $userRule,
        ];

        // Only the broad ability lifts the restriction (managers)
        if ($user?->tokenCan(Abilities::CreateProduct)) {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }

    /**
     * Runs before validation. On /users/{user}/products the author id is in the URL,
     * so we copy it into a "user" field that the rules above can validate.
     */
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.products.store')) {
            $this->merge([
                'user' => $this->route('user')->getKey(),
            ]);
        }
    }

    public function bodyParameters(): array
    {
        $userIdAttr = $this->routeIs('products.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        return [
            'data.attributes.product' => [
                'description' => 'The name of the product.',
                'example' => 'Wireless keyboard',
            ],
            'data.attributes.description' => [
                'description' => 'A description of the product.',
                'example' => 'A compact wireless keyboard with backlit keys.',
            ],
            'data.attributes.status' => [
                'description' => 'The product status. Allowed values are A, C, H, and X.',
                'example' => 'A',
            ],
            $userIdAttr => [
                'description' => $userIdAttr === 'user'
                    ? 'The author ID taken from the URL.'
                    : 'The ID of the user who will own the product.',
                'example' => 1,
            ],
        ];
    }
}
