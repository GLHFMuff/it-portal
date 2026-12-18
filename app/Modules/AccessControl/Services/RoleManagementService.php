<?php

namespace App\Modules\AccessControl\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleManagementService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function syncRolePermissions(Role $role, array $permissions, User $actor): Role
    {
        if ($role->name === 'Super Admin' && ! $actor->hasRole('Super Admin')) {
            throw new AuthorizationException('Only a Super Admin can modify the Super Admin role.');
        }

        DB::transaction(function () use ($role, $permissions, $actor): void {
            $role->syncPermissions($permissions);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $this->logger->log(
                'access_control',
                'role_permissions_updated',
                "Updated permissions for role {$role->name}",
                subject: $role,
                properties: ['permissions' => $permissions],
                actorId: $actor->id
            );
        });

        return $role->fresh('permissions');
    }
}
