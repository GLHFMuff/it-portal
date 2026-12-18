<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">IT Members</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Manage IT department profiles, linked login accounts, and roles.</p>
        </div>
        @can('members.create')
            <button wire:click="openCreate" type="button"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                + Add IT Member
            </button>
        @endcan
    </div>

    <x-card>
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search name, employee ID, email, department..."
                   class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            <select wire:model.live="statusFilter"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">All statuses</option>
                @foreach(\App\Modules\Members\Models\MemberProfile::STATUSES as $st)
                    <option value="{{ $st }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Employee ID</th>
                        <th class="px-4 py-3">Full Name</th>
                        <th class="px-4 py-3">Department / Position</th>
                        <th class="px-4 py-3">Login Account</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($members as $member)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $member->employee_id }}</td>
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('members.show', $member->id) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $member->full_name }}
                                </a>
                                <div class="text-xs text-slate-400">{{ $member->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                                {{ $member->department ?? '—' }} · {{ $member->position ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                @if($member->user)
                                    <div class="flex flex-wrap items-center gap-1">
                                        <x-badge :variant="$member->user->is_active ? 'success' : 'danger'">
                                            {{ $member->user->is_active ? 'Active' : 'Disabled' }}
                                        </x-badge>
                                        @foreach($member->user->roles as $role)
                                            <x-badge variant="info">{{ $role->name }}</x-badge>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">No login account</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :variant="$member->status === 'active' ? 'success' : 'warning'">{{ ucfirst(str_replace('_', ' ', $member->status)) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @can('users.manage')
                                    @if(!$member->user)
                                        <button wire:click="openCreateAccount({{ $member->id }})" type="button" class="text-xs font-medium text-emerald-600 hover:text-emerald-500">Create Login</button>
                                    @else
                                        <button wire:click="toggleAccount({{ $member->id }})" type="button" class="text-xs font-medium text-amber-600 hover:text-amber-500">
                                            {{ $member->user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    @endif
                                @endcan
                                @can('update', $member)
                                    <button wire:click="openEdit({{ $member->id }})" type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">Edit</button>
                                @endcan
                                @can('delete', $member)
                                    <button wire:click="deleteMember({{ $member->id }})" wire:confirm="Archive this member?" type="button" class="text-xs font-medium text-rose-600 hover:text-rose-500">Delete</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">No IT members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $members->links() }}</div>
    </x-card>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="w-full max-w-lg rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold">{{ $editingId ? 'Edit IT Member' : 'Add IT Member' }}</h2>
                <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium">Employee ID *</label>
                        <input wire:model="employee_id" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('employee_id') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Full Name *</label>
                        <input wire:model="full_name" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('full_name') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium">Email *</label>
                        <input wire:model="email" type="email" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('email') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Department</label>
                        <input wire:model="department" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Position</label>
                        <input wire:model="position" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Phone</label>
                        <input wire:model="phone" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Status *</label>
                        <select wire:model="status" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                            @foreach(\App\Modules\Members\Models\MemberProfile::STATUSES as $st)
                                <option value="{{ $st }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showAccountModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold">Create Login Account</h2>
                <form wire:submit="createAccount" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-xs font-medium">Initial Password *</label>
                        <input wire:model="accountPassword" type="password" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('accountPassword') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Roles</label>
                        <div class="mt-2 grid grid-cols-2 gap-2">
                            @foreach($roles as $role)
                                <label class="flex items-center gap-2 text-xs">
                                    <input type="checkbox" wire:model="accountRoles" value="{{ $role->name }}" class="rounded border-slate-300">
                                    {{ $role->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showAccountModal', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
