<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900 dark:text-white">System Settings</h1>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Configure portal identity and operational limits.</p>
    </div>

    <x-card class="max-w-2xl">
        <form wire:submit="save" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">Portal Name</label>
                <input wire:model="portalName" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                @error('portalName') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">Organization</label>
                <input wire:model="organization" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                @error('organization') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">Timezone</label>
                    <input wire:model="timezone" type="text" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300">Max Attachment Size (MB)</label>
                    <input wire:model="maxAttachmentSizeMb" type="number" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
            </div>

            @can('settings.update')
                <div class="pt-2">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                        Save Settings
                    </button>
                </div>
            @endcan
        </form>
    </x-card>
</div>
