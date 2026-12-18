<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view',

        'servers.view',
        'servers.create',
        'servers.update',
        'servers.delete',

        'vms.view',
        'vms.create',
        'vms.update',
        'vms.delete',

        'members.view',
        'members.create',
        'members.update',
        'members.delete',

        'assignments.view',
        'assignments.view_all',
        'assignments.create',
        'assignments.assign',
        'assignments.update',
        'assignments.delete',

        'attachments.upload',
        'attachments.download',
        'attachments.delete',

        'activity_logs.view',

        'settings.view',
        'settings.update',

        'users.manage',
        'roles.manage',
        'permissions.manage',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $superAdmin->syncPermissions(self::PERMISSIONS);

        $itFunctional = Role::findOrCreate('IT Functional', 'web');
        $itFunctional->syncPermissions([
            'dashboard.view',
            'servers.view', 'servers.create', 'servers.update', 'servers.delete',
            'vms.view', 'vms.create', 'vms.update', 'vms.delete',
            'members.view', 'members.create', 'members.update', 'members.delete',
            'assignments.view', 'assignments.view_all', 'assignments.create', 'assignments.assign', 'assignments.update', 'assignments.delete',
            'attachments.upload', 'attachments.download', 'attachments.delete',
            'activity_logs.view',
            'settings.view',
        ]);

        $itLead = Role::findOrCreate('IT Lead', 'web');
        $itLead->syncPermissions([
            'dashboard.view',
            'servers.view', 'servers.create', 'servers.update',
            'vms.view', 'vms.create', 'vms.update',
            'members.view',
            'assignments.view', 'assignments.view_all', 'assignments.create', 'assignments.assign', 'assignments.update',
            'attachments.upload', 'attachments.download',
            'activity_logs.view',
        ]);

        $itProgrammer = Role::findOrCreate('IT Programmer', 'web');
        $itProgrammer->syncPermissions([
            'dashboard.view',
            'servers.view',
            'vms.view',
            'members.view',
            'assignments.view', 'assignments.update',
            'attachments.upload', 'attachments.download',
        ]);

        $viewer = Role::findOrCreate('Viewer', 'web');
        $viewer->syncPermissions([
            'dashboard.view',
            'servers.view',
            'vms.view',
            'members.view',
            'assignments.view', 'assignments.view_all',
            'attachments.download',
        ]);
    }
}
