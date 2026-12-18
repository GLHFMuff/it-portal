<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Assignments</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Track IT tasks, infrastructure targets, deadlines, and documentation.</p>
        </div>
        @can('assignments.create')
            <button wire:click="openCreate" type="button"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                + New Assignment
            </button>
        @endcan
    </div>

    <x-card>
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search title..."
                   class="w-full max-w-xs rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            <select wire:model.live="statusFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">All statuses</option>
                @foreach(\App\Modules\Assignments\Models\Assignment::STATUSES as $st)
                    <option value="{{ $st }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
            <select wire:model.live="priorityFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">All priorities</option>
                @foreach(\App\Modules\Assignments\Models\Assignment::PRIORITIES as $pr)
                    <option value="{{ $pr }}">{{ ucfirst($pr) }}</option>
                @endforeach
            </select>
            <select wire:model.live="serverFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">All physical servers</option>
                @foreach($servers as $srv)
                    <option value="{{ $srv->id }}">{{ $srv->hostname }}</option>
                @endforeach
            </select>
            <select wire:model.live="vmFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">All VMs</option>
                @foreach($vms as $vm)
                    <option value="{{ $vm->id }}">{{ $vm->vm_name }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-1.5 text-xs font-medium">
                <input type="checkbox" wire:model.live="onlyOverdue" class="rounded border-slate-300">
                Overdue only
            </label>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Assignees</th>
                        <th class="px-4 py-3">Infrastructure</th>
                        <th class="px-4 py-3">Priority</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($assignments as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('assignments.show', $item->id) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $item->title }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                                {{ $item->assignees->pluck('full_name')->implode(', ') ?: 'Unassigned' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">
                                {{ $item->physicalServers->count() }} srv · {{ $item->virtualMachines->count() }} vm
                            </td>
                            <td class="px-4 py-3">
                                @php $pVar = match($item->priority) { 'critical' => 'danger', 'high' => 'warning', 'medium' => 'info', default => 'neutral' }; @endphp
                                <x-badge :variant="$pVar">{{ ucfirst($item->priority) }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :variant="$item->status === 'completed' ? 'success' : 'info'">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-xs {{ $item->isOverdue() ? 'font-semibold text-rose-600' : 'text-slate-500' }}">
                                {{ $item->due_date?->format('Y-m-d') ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @can('update', $item)
                                    <button wire:click="openEdit({{ $item->id }})" type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">Edit</button>
                                @endcan
                                @can('delete', $item)
                                    <button wire:click="deleteAssignment({{ $item->id }})" wire:confirm="Archive this assignment?" type="button" class="text-xs font-medium text-rose-600 hover:text-rose-500">Delete</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-slate-500">No assignments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $assignments->links() }}</div>
    </x-card>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ $editingId ? 'Edit Assignment' : 'New Assignment' }}</h2>
                <form wire:submit="save" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-xs font-medium">Title *</label>
                        <input wire:model="title" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        @error('title') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Description</label>
                        <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-medium">Priority *</label>
                            <select wire:model="priority" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                @foreach(\App\Modules\Assignments\Models\Assignment::PRIORITIES as $pr)
                                    <option value="{{ $pr }}">{{ ucfirst($pr) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Status *</label>
                            <select wire:model="status" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                @foreach(\App\Modules\Assignments\Models\Assignment::STATUSES as $st)
                                    <option value="{{ $st }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium">Due Date</label>
                            <input wire:model="due_date" type="date" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        </div>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-3">
                        <div x-data="{ q: '' }" class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div class="mb-2 flex items-center justify-between">
                                <label class="text-xs font-semibold text-slate-700 dark:text-slate-200">Assignees</label>
                                <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[11px] font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                    {{ count($selectedAssignees) }} selected
                                </span>
                            </div>
                            <input x-model="q" type="search" placeholder="Search member..."
                                   class="mb-2 block w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                            <div class="max-h-36 overflow-y-auto space-y-1 pr-1">
                                @foreach($members as $m)
                                    <label x-show="q === '' || '{{ strtolower($m->full_name.' '.$m->employee_id) }}'.includes(q.toLowerCase())"
                                           class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-800">
                                        <input type="checkbox" wire:model.live="selectedAssignees" value="{{ $m->id }}" class="rounded border-slate-300 text-indigo-600">
                                        <span class="truncate">{{ $m->full_name }}</span>
                                        <span class="ml-auto text-[10px] text-slate-400">{{ $m->employee_id }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div x-data="{ q: '' }" class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div class="mb-2 flex items-center justify-between">
                                <label class="text-xs font-semibold text-slate-700 dark:text-slate-200">Physical Servers</label>
                                <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[11px] font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                    {{ count($selectedServers) }} selected
                                </span>
                            </div>
                            <input x-model="q" type="search" placeholder="Search server or asset code..."
                                   class="mb-2 block w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                            <div class="max-h-36 overflow-y-auto space-y-1 pr-1">
                                @foreach($servers as $srv)
                                    <label x-show="q === '' || '{{ strtolower($srv->hostname.' '.$srv->asset_code) }}'.includes(q.toLowerCase())"
                                           class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-800">
                                        <input type="checkbox" wire:model.live="selectedServers" value="{{ $srv->id }}" class="rounded border-slate-300 text-indigo-600">
                                        <span class="truncate font-medium">{{ $srv->hostname }}</span>
                                        <span class="ml-auto text-[10px] font-mono text-slate-400">{{ $srv->asset_code }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div x-data="{ q: '' }" class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <div class="mb-2 flex items-center justify-between">
                                <label class="text-xs font-semibold text-slate-700 dark:text-slate-200">Virtual Machines</label>
                                <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[11px] font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                    {{ count($selectedVms) }} selected
                                </span>
                            </div>
                            <input x-model="q" type="search" placeholder="Search VM or host..."
                                   class="mb-2 block w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                            <div class="max-h-36 overflow-y-auto space-y-1 pr-1">
                                @forelse($availableVms as $vm)
                                    <label x-show="q === '' || '{{ strtolower($vm->vm_name.' '.($vm->physicalServer?->hostname ?? '')) }}'.includes(q.toLowerCase())"
                                           class="flex cursor-pointer items-center gap-2 rounded px-2 py-1.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-800">
                                        <input type="checkbox" wire:model.live="selectedVms" value="{{ $vm->id }}" class="rounded border-slate-300 text-indigo-600">
                                        <span class="truncate font-medium">{{ $vm->vm_name }}</span>
                                        <span class="ml-auto text-[10px] text-slate-400">{{ $vm->physicalServer?->hostname ?? '—' }}</span>
                                    </label>
                                @empty
                                    <p class="px-2 py-4 text-center text-xs text-slate-400">
                                        {{ empty($selectedServers) ? 'Pilih Physical Server terlebih dahulu.' : 'Tidak ada VM pada server terpilih.' }}
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
