<?php

namespace App\Modules\PhysicalServers\Policies;

use App\Models\User;
use App\Modules\PhysicalServers\Models\PhysicalServer;

class PhysicalServerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('servers.view');
    }

    public function view(User $user, PhysicalServer $server): bool
    {
        return $user->can('servers.view');
    }

    public function create(User $user): bool
    {
        return $user->can('servers.create');
    }

    public function update(User $user, PhysicalServer $server): bool
    {
        return $user->can('servers.update');
    }

    public function delete(User $user, PhysicalServer $server): bool
    {
        return $user->can('servers.delete');
    }
}
