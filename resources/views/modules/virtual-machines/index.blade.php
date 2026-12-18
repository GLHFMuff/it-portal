<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Virtual Machines</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Manage guest VMs and their parent physical server assignments.</p>
        </div>
        @can('vms.create')
            <button wire:click="openCreate" type="button"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                + Add Virtual Machine
            </button>
        @endcan
    </div>

    <x-card>
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search VM name, IP, purpose..."
                   class="w-full max-w-xs rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            <select wire:model.live="hostFilter"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">All physical hosts</option>
                @foreach($hosts as $host)
                    <option value="{{ $host->id }}">{{ $host->hostname }}</option>
                @endforeach
            </select>
            <select wire:model.live="statusFilter"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">All statuses</option>
                @foreach(\App\Modules\VirtualMachines\Models\VirtualMachine::STATUSES as $st)
                    <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">VM Name</th>
                        <th class="px-4 py-3">Physical Host</th>
                        <th class="px-4 py-3">IP Address</th>
                        <th class="px-4 py-3">vCPU / RAM</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($vms as $vm)
                        <tr>
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('vms.show', $vm->id) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $vm->vm_name }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                @if($vm->physicalServer)
                                    <a href="{{ route('servers.show', $vm->physicalServer->id) }}" class="text-xs text-slate-700 hover:underline dark:text-slate-300">
                                        {{ $vm->physicalServer->hostname }}
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-600 dark:text-slate-300">{{ $vm->ip_address ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">{{ $vm->cpu_cores }} vCPU · {{ $vm->ram ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <x-badge :variant="$vm->status === 'running' ? 'success' : 'neutral'">{{ ucfirst($vm->status) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @can('update', $vm)
                                    <button wire:click="openEdit({{ $vm->id }})" type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">Edit</button>
                                @endcan
                                @can('delete', $vm)
                                    <button wire:click="deleteVm({{ $vm->id }})" wire:confirm="Archive this virtual machine?" type="button" class="text-xs font-medium text-rose-600 hover:text-rose-500">Delete</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">No virtual machines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $vms->links() }}</div>
    </x-card>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ $editingId ? 'Edit Virtual Machine' : 'Add Virtual Machine' }}</h2>
                <form wire:submit="save" class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium">Physical Host *</label>
                        <select wire:model="physical_server_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                            <option value="">Select physical server...</option>
                            @foreach($hosts as $host)
                                <option value="{{ $host->id }}">{{ $host->hostname }}</option>
                            @endforeach
                        </select>
                        @error('physical_server_id') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">VM Name *</label>
                        <input wire:model="vm_name" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('vm_name') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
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
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium">VM Directory Location</label>
                        <input wire:model="vm_directory" type="text" placeholder="/var/lib/vz/images/101" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Status *</label>
                        <select wire:model="status" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                            @foreach(\App\Modules\VirtualMachines\Models\VirtualMachine::STATUSES as $st)
                                <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Hypervisor</label>
                        <input wire:model="hypervisor" type="text" placeholder="Proxmox, VMware ESXi, Hyper-V" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">CPU Cores *</label>
                        <input wire:model="cpu_cores" type="number" min="1" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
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
                        <label class="block text-xs font-medium">Purpose</label>
                        <input wire:model="purpose" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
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
