<?php

namespace App\Modules\Members\Policies;

use App\Models\User;
use App\Modules\Members\Models\MemberProfile;

class MemberProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('members.view');
    }

    public function view(User $user, MemberProfile $member): bool
    {
        return $user->can('members.view');
    }

    public function create(User $user): bool
    {
        return $user->can('members.create');
    }

    public function update(User $user, MemberProfile $member): bool
    {
        return $user->can('members.update');
    }

    public function delete(User $user, MemberProfile $member): bool
    {
        return $user->can('members.delete');
    }
}
