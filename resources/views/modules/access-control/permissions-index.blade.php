<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Permissions Catalog</h1>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Granular permissions grouped by module.</p>
    </div>

    <input wire:model.live.debounce.300ms="search" type="search" placeholder="Filter permissions..."
           class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-white">

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach($groupedPermissions as $group => $items)
            <x-card :title="strtoupper($group)">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($items as $permission)
                        <x-badge variant="neutral">{{ $permission->name }}</x-badge>
                    @endforeach
                </div>
            </x-card>
        @endforeach
    </div>
</div>
