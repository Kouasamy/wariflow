<?php

namespace App\Policies;

use App\Models\Quote;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class QuotePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_quotes');
    }

    public function view(User $user, Quote $quote): bool
    {
        return $user->hasPermissionTo('view_quotes');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_quotes');
    }

    public function update(User $user, Quote $quote): bool
    {
        return $user->hasPermissionTo('manage_quotes');
    }

    public function delete(User $user, Quote $quote): bool
    {
        return $user->hasPermissionTo('manage_quotes');
    }

    public function restore(User $user, Quote $quote): bool
    {
        return $user->hasPermissionTo('manage_quotes');
    }

    public function forceDelete(User $user, Quote $quote): bool
    {
        return $user->hasPermissionTo('manage_quotes');
    }
}
