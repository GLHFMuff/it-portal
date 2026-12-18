<?php

namespace App\Modules\Members\Services;

use App\Models\User;
use App\Modules\AccessControl\Services\UserManagementService;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use App\Modules\Members\Models\MemberProfile;
use Illuminate\Support\Facades\DB;

class MemberManagementService
{
    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly UserManagementService $userService
    ) {}

    public function create(array $data, User $actor): MemberProfile
    {
        return DB::transaction(function () use ($data, $actor): MemberProfile {
            $member = MemberProfile::create($data);

            $this->logger->log(
                'members',
                'created',
                "Created IT member {$member->full_name} ({$member->employee_id})",
                subject: $member,
                actorId: $actor->id
            );

            return $member;
        });
    }

    public function update(MemberProfile $member, array $data, User $actor): MemberProfile
    {
        return DB::transaction(function () use ($member, $data, $actor): MemberProfile {
            $member->update($data);

            $this->logger->log(
                'members',
                'updated',
                "Updated IT member {$member->full_name}",
                subject: $member,
                properties: ['status' => $member->status],
                actorId: $actor->id
            );

            return $member;
        });
    }

    public function delete(MemberProfile $member, User $actor): void
    {
        DB::transaction(function () use ($member, $actor): void {
            $name = $member->full_name;
            $member->delete();

            $this->logger->log(
                'members',
                'deleted',
                "Archived IT member {$name}",
                subject: $member,
                actorId: $actor->id
            );
        });
    }

    public function createAndLinkAccount(MemberProfile $member, string $password, array $roles, User $actor): User
    {
        return DB::transaction(function () use ($member, $password, $roles, $actor): User {
            $baseUsername = strtolower(explode('@', $member->email)[0] ?: $member->employee_id);
            $username = $baseUsername;
            $suffix = 1;
            while (User::query()->where('username', $username)->exists()) {
                $username = $baseUsername.$suffix++;
            }

            $user = $this->userService->createUser([
                'name' => $member->full_name,
                'username' => $username,
                'email' => $member->email,
                'password' => $password,
                'is_active' => true,
            ], $roles, $actor);

            $member->update(['user_id' => $user->id]);

            $this->logger->log(
                'members',
                'account_linked',
                "Created and linked login account for {$member->full_name}",
                subject: $member,
                properties: ['user_id' => $user->id, 'roles' => $roles],
                actorId: $actor->id
            );

            return $user;
        });
    }

    public function toggleAccountStatus(MemberProfile $member, User $actor): void
    {
        if (! $member->user) {
            return;
        }

        $targetUser = $member->user;
        $newStatus = ! $targetUser->is_active;

        $this->userService->updateUser(
            $targetUser,
            [
                'name' => $targetUser->name,
                'email' => $targetUser->email,
                'is_active' => $newStatus,
            ],
            $targetUser->getRoleNames()->toArray(),
            $actor
        );
    }
}
