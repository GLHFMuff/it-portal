<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Roles</h1>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Manage role-based access control and permission assignments.</p>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach($roles as $role)
            <x-card :title="$role->name" :subtitle="$role->users_count.' users · '.$role->permissions_count.' permissions'">
                <div class="flex justify-end">
                    @can('update', $role)
                        <button wire:click="editRole({{ $role->id }})" type="button"
                                class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Manage Permissions
                        </button>
                    @endcan
                </div>
            </x-card>
        @endforeach
    </div>

    @if($editingRoleId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="max-h-[85vh] w-full max-w-2xl overflow-y-auto rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Permissions for {{ $editingRoleName }}</h2>
                <form wire:submit="savePermissions" class="mt-4 space-y-4">
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                        @foreach($permissions as $permission)
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 p-2 text-xs dark:border-slate-800">
                                <input type="checkbox" wire:model="selectedPermissions" value="{{ $permission->name }}" class="rounded border-slate-300">
                                <span>{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('editingRoleId', null)"
                                class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium text-slate-700 dark:border-slate-700 dark:text-slate-300">
                            Cancel
                        </button>
                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                            Save Permissions
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
