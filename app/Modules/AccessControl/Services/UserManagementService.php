<?php

namespace App\Modules\AccessControl\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserManagementService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function createUser(array $data, array $roles, User $actor): User
    {
        $this->guardRoleAssignment($roles, $actor);

        return DB::transaction(function () use ($data, $roles, $actor): User {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $user->syncRoles($roles);

            $this->logger->log(
                'access_control',
                'user_created',
                "Created user {$user->email}",
                subject: $user,
                properties: ['roles' => $roles],
                actorId: $actor->id
            );

            return $user;
        });
    }

    public function updateUser(User $target, array $data, array $roles, User $actor): User
    {
        $this->guardRoleAssignment($roles, $actor);

        if ($target->id === $actor->id && isset($data['is_active']) && ! $data['is_active']) {
            throw new AuthorizationException('You cannot deactivate your own account.');
        }

        if ($target->hasRole('Super Admin') && ! in_array('Super Admin', $roles, true)) {
            $otherSuperAdmins = User::role('Super Admin')
                ->where('id', '!=', $target->id)
                ->where('is_active', true)
                ->count();

            if ($otherSuperAdmins === 0) {
                throw new AuthorizationException('Cannot remove the last active Super Admin role.');
            }
        }

        return DB::transaction(function () use ($target, $data, $roles, $actor): User {
            $payload = [
                'name' => $data['name'],
                'username' => $data['username'] ?? $target->username,
                'email' => $data['email'],
                'is_active' => (bool) ($data['is_active'] ?? $target->is_active),
            ];

            if (! empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }

            $target->update($payload);
            $target->syncRoles($roles);

            $this->logger->log(
                'access_control',
                'user_updated',
                "Updated user {$target->email}",
                subject: $target,
                properties: ['roles' => $roles, 'is_active' => $target->is_active],
                actorId: $actor->id
            );

            return $target;
        });
    }

    public function deleteUser(User $target, User $actor): void
    {
        if ($target->id === $actor->id) {
            throw new AuthorizationException('You cannot delete your own account.');
        }

        if ($target->hasRole('Super Admin')) {
            $otherSuperAdmins = User::role('Super Admin')
                ->where('id', '!=', $target->id)
                ->where('is_active', true)
                ->count();

            if ($otherSuperAdmins === 0) {
                throw new AuthorizationException('Cannot delete the last active Super Admin.');
            }
        }

        DB::transaction(function () use ($target, $actor): void {
            $username = $target->username ?? $target->email;
            $target->delete();

            $this->logger->log(
                'access_control',
                'user_deleted',
                "Deleted user {$username}",
                actorId: $actor->id
            );
        });
    }

    private function guardRoleAssignment(array $roles, User $actor): void
    {
        if (in_array('Super Admin', $roles, true) && ! $actor->hasRole('Super Admin')) {
            throw new AuthorizationException('Only a Super Admin can assign the Super Admin role.');
        }
    }
}
