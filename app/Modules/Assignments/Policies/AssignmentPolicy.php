<?php

namespace App\Modules\Assignments\Policies;

use App\Models\User;
use App\Modules\Assignments\Models\Assignment;

class AssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('assignments.view');
    }

    public function view(User $user, Assignment $assignment): bool
    {
        if (! $user->can('assignments.view')) {
            return false;
        }

        if ($user->can('assignments.view_all')) {
            return true;
        }

        return $this->isCreatorOrAssignee($user, $assignment);
    }

    public function create(User $user): bool
    {
        return $user->can('assignments.create');
    }

    public function update(User $user, Assignment $assignment): bool
    {
        if (! $user->can('assignments.update')) {
            return false;
        }

        if ($user->can('assignments.view_all')) {
            return true;
        }

        return $this->isCreatorOrAssignee($user, $assignment);
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return $user->can('assignments.delete');
    }

    private function isCreatorOrAssignee(User $user, Assignment $assignment): bool
    {
        if ($assignment->created_by === $user->id) {
            return true;
        }

        $memberId = $user->memberProfile?->id;
        if (! $memberId) {
            return false;
        }

        return $assignment->assignees()->where('member_profiles.id', $memberId)->exists();
    }
}
