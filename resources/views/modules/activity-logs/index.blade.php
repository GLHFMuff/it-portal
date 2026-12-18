<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Activity Logs</h1>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">System-wide audit trail of user and administrative actions.</p>
    </div>

    <x-card>
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search descriptions..."
                   class="w-full max-w-xs rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            <select wire:model.live="module"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">All modules</option>
                @foreach($modules as $mod)
                    <option value="{{ $mod }}">{{ $mod }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Time</th>
                        <th class="px-4 py-3">Actor</th>
                        <th class="px-4 py-3">Module</th>
                        <th class="px-4 py-3">Action</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr>
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $log->actor?->name ?? 'System' }}</td>
                            <td class="px-4 py-3"><x-badge variant="info">{{ $log->module }}</x-badge></td>
                            <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">{{ $log->action }}</td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-200">{{ $log->description }}</td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">No activity logs recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $logs->links() }}</div>
    </x-card>
</div>
