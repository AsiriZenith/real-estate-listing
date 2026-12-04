<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

/**
 * Authorization rules for property listings.
 * Laravel finds this policy automatically (Property model -> PropertyPolicy).
 */
class PropertyPolicy
{
    /**
     * Only the owner of a listing can update it.
     */
    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }

    /**
     * Only the owner of a listing can delete it.
     */
    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }
}
