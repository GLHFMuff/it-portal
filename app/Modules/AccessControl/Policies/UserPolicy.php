<?php

namespace App\Modules\AccessControl\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('users.manage');
    }

    public function create(User $actor): bool
    {
        return $actor->can('users.manage');
    }

    public function update(User $actor, User $target): bool
    {
        if (! $actor->can('users.manage')) {
            return false;
        }

        if ($target->hasRole('Super Admin') && ! $actor->hasRole('Super Admin')) {
            return false;
        }

        return true;
    }

    public function delete(User $actor, User $target): bool
    {
        if ($actor->id === $target->id) {
            return false;
        }

        return $this->update($actor, $target);
    }
}
