<?php

namespace App\Modules\AccessControl\Livewire;

use App\Modules\AccessControl\Services\RoleManagementService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Roles — Access Control')]
class RolesIndex extends Component
{
    use AuthorizesRequests;

    public ?int $editingRoleId = null;
    public string $editingRoleName = '';
    public array $selectedPermissions = [];

    public function editRole(int $roleId): void
    {
        $role = Role::query()->with('permissions')->findOrFail($roleId);
        $this->authorize('update', $role);

        $this->editingRoleId = $role->id;
        $this->editingRoleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
    }

    public function savePermissions(RoleManagementService $service): void
    {
        $role = Role::query()->findOrFail($this->editingRoleId);
        $this->authorize('update', $role);

        $service->syncRolePermissions($role, $this->selectedPermissions, auth()->user());
        $this->editingRoleId = null;
        session()->flash('success', "Permissions updated for {$role->name}.");
    }

    public function render()
    {
        $this->authorize('viewAny', Role::class);

        return view('modules.access-control.roles-index', [
            'roles' => Role::query()->withCount(['permissions', 'users'])->orderBy('name')->get(),
            'permissions' => Permission::query()->orderBy('name')->get(),
        ]);
    }
}
