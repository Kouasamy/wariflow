<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_products');
    }

    public function view(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('view_products');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_products');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage_products');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage_products');
    }

    public function restore(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage_products');
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage_products');
    }
}
