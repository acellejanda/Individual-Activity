<?php

namespace App\Policies\V1;

use App\Models\Product;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for products. Each method returns true (allowed) or false (denied).
 */
class ProductPolicy
{
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateProduct)
            || ($user->tokenCan(Abilities::CreateOwnProduct)
                && $user->id === (int) request()->input('data.relationships.user.data.id'));
    }

    public function update(User $user, Product $product): bool
    {
        return $user->tokenCan(Abilities::UpdateProduct)
            || ($user->tokenCan(Abilities::UpdateOwnProduct) && $user->id === $product->user_id);
    }

    public function replace(User $user, Product $product): bool
    {
        return $user->tokenCan(Abilities::ReplaceProduct);
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->tokenCan(Abilities::DeleteProduct)
            || ($user->tokenCan(Abilities::DeleteOwnProduct) && $user->id === $product->user_id);
    }
}
