<?php

namespace App\Modules\AccessControl\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('roles.manage');
    }

    public function create(User $actor): bool
    {
        return $actor->can('roles.manage');
    }

    public function update(User $actor, Role $role): bool
    {
        if (! $actor->can('roles.manage')) {
            return false;
        }

        if ($role->name === 'Super Admin' && ! $actor->hasRole('Super Admin')) {
            return false;
        }

        return true;
    }

    public function delete(User $actor, Role $role): bool
    {
        if ($role->name === 'Super Admin') {
            return false;
        }

        return $this->update($actor, $role);
    }
}
