<?php

namespace App\Modules\AccessControl\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

#[Layout('layouts.app')]
#[Title('Permissions — Access Control')]
class PermissionsIndex extends Component
{
    public string $search = '';

    public function render()
    {
        abort_unless(auth()->user()->can('permissions.manage'), 403);

        $permissions = Permission::query()
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $p) => explode('.', $p->name)[0] ?? 'general');

        return view('modules.access-control.permissions-index', [
            'groupedPermissions' => $permissions,
        ]);
    }
}
