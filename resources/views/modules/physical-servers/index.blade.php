<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Physical Servers</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Manage bare-metal host inventory, specifications, and status.</p>
        </div>
        @can('servers.create')
            <button wire:click="openCreate" type="button"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                + Add Physical Server
            </button>
        @endcan
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-card><div class="text-xs text-slate-500">Total Servers</div><div class="mt-1 text-2xl font-bold">{{ $stats['total'] }}</div></x-card>
        <x-card><div class="text-xs text-slate-500">Total VMs</div><div class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['total_vms'] }}</div></x-card>
        <x-card><div class="text-xs text-slate-500">Active</div><div class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['active'] }}</div></x-card>
        <x-card><div class="text-xs text-slate-500">Maintenance</div><div class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['maintenance'] }}</div></x-card>
        <x-card><div class="text-xs text-slate-500">Offline</div><div class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['offline'] }}</div></x-card>
    </div>

    <x-card>
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search hostname, asset code, IP, location..."
                   class="w-full max-w-xs rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            <select wire:model.live="statusFilter"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">All statuses</option>
                @foreach(\App\Modules\PhysicalServers\Models\PhysicalServer::STATUSES as $st)
                    <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Hostname</th>
                        <th class="px-4 py-3">Asset Code</th>
                        <th class="px-4 py-3">IP Address</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">VMs</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($servers as $server)
                        <tr>
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('servers.show', $server->id) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $server->hostname }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-600 dark:text-slate-300">{{ $server->asset_code }}</td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-600 dark:text-slate-300">{{ $server->ip_address ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $server->location ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('vms.index', ['hostFilter' => $server->id]) }}" title="Open VMs on this server">
                                    <x-badge variant="info">{{ $server->virtual_machines_count }} VMs</x-badge>
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                @php $variant = match($server->status) { 'active' => 'success', 'maintenance' => 'warning', 'offline', 'decommissioned' => 'danger', default => 'neutral' }; @endphp
                                <x-badge :variant="$variant">{{ ucfirst($server->status) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @can('update', $server)
                                    <button wire:click="openEdit({{ $server->id }})" type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">Edit</button>
                                @endcan
                                @can('delete', $server)
                                    <button wire:click="deleteServer({{ $server->id }})" wire:confirm="Archive this physical server?" type="button" class="text-xs font-medium text-rose-600 hover:text-rose-500">Delete</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-slate-500">No physical servers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $servers->links() }}</div>
    </x-card>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ $editingId ? 'Edit Physical Server' : 'Add Physical Server' }}</h2>
                <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium">Hostname *</label>
                        <input wire:model="hostname" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('hostname') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Asset Code *</label>
                        <input wire:model="asset_code" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('asset_code') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">IP Address</label>
                        <input wire:model="ip_address" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('ip_address') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Public IP</label>
                        <input wire:model="public_ip" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('public_ip') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Login Username</label>
                        <input wire:model="login_username" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div x-data="{ showPwd: false }">
                        <label class="block text-xs font-medium">Login Password {{ $editingId ? '(leave blank to keep)' : '' }}</label>
                        <div class="relative mt-1">
                            <input wire:model="login_password" :type="showPwd ? 'text' : 'password'"
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 pr-14 text-sm dark:border-slate-700 dark:bg-slate-800">
                            <button @click="showPwd = !showPwd" type="button"
                                    class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-indigo-600 hover:text-indigo-500">
                                <span x-text="showPwd ? 'Hide' : 'Show'"></span>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Manufacturer</label>
                        <input wire:model="manufacturer" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Model</label>
                        <input wire:model="model" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Serial Number</label>
                        <input wire:model="serial_number" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('serial_number') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Processor</label>
                        <input wire:model="processor" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">RAM</label>
                        <input wire:model="ram" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Storage</label>
                        <input wire:model="storage" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Operating System</label>
                        <input wire:model="operating_system" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Location</label>
                        <input wire:model="location" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Status *</label>
                        <select wire:model="status" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                            @foreach(\App\Modules\PhysicalServers\Models\PhysicalServer::STATUSES as $st)
                                <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-medium">Description</label>
                        <textarea wire:model="description" rows="2" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
                    </div>
                    <div class="sm:col-span-3 flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
