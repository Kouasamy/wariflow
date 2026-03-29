<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CustomerPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_clients');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('view_clients');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_clients');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('manage_clients');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('manage_clients');
    }

    public function restore(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('manage_clients');
    }

    public function forceDelete(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('manage_clients');
    }
}
