<?php

namespace App\Modules\VirtualMachines\Policies;

use App\Models\User;
use App\Modules\VirtualMachines\Models\VirtualMachine;

class VirtualMachinePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('vms.view');
    }

    public function view(User $user, VirtualMachine $vm): bool
    {
        return $user->can('vms.view');
    }

    public function create(User $user): bool
    {
        return $user->can('vms.create');
    }

    public function update(User $user, VirtualMachine $vm): bool
    {
        return $user->can('vms.update');
    }

    public function delete(User $user, VirtualMachine $vm): bool
    {
        return $user->can('vms.delete');
    }
}
