<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('assignments.index') }}" class="text-xs text-indigo-600 hover:underline">&larr; Back to Assignments</a>
            <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">{{ $assignment->title }}</h1>
            <p class="text-xs text-slate-500">
                Created by {{ $assignment->creator?->name ?? 'System' }}
                · Priority: <span class="font-medium">{{ ucfirst($assignment->priority) }}</span>
                · Due: {{ $assignment->due_date?->format('Y-m-d') ?? 'None' }}
            </p>
        </div>

        @can('update', $assignment)
            <div class="flex items-center gap-2">
                <select wire:model="newStatus" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                    @foreach(\App\Modules\Assignments\Models\Assignment::STATUSES as $st)
                        <option value="{{ $st }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
                <button wire:click="updateStatus" type="button" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">
                    Update Status
                </button>
            </div>
        @endcan
    </div>

    @if($assignment->description)
        <x-card title="Description">
            <p class="whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $assignment->description }}</p>
        </x-card>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Assigned Members">
            @forelse($assignment->assignees as $member)
                <div class="py-1.5 text-sm">
                    <a href="{{ route('members.show', $member->id) }}" class="font-medium text-indigo-600 hover:underline">{{ $member->full_name }}</a>
                    <span class="ml-2 text-xs text-slate-400">{{ $member->employee_id }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-500">No members assigned.</p>
            @endforelse
        </x-card>

        <x-card title="Target Infrastructure">
            <div class="space-y-3 text-sm">
                <div>
                    <div class="text-xs font-semibold uppercase text-slate-500">Physical Servers</div>
                    @forelse($assignment->physicalServers as $srv)
                        <div class="mt-1">
                            {{ $srv->hostname }} <span class="text-xs text-slate-400">({{ $srv->asset_code }})</span>
                            @if($srv->trashed()) <x-badge variant="warning">Archived</x-badge> @endif
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">None</div>
                    @endforelse
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-slate-500">Virtual Machines</div>
                    @forelse($assignment->virtualMachines as $vm)
                        <div class="mt-1">
                            {{ $vm->vm_name }}
                            <span class="text-xs text-slate-400">(Host: {{ $vm->physicalServer?->hostname ?? '—' }})</span>
                            @if($vm->trashed()) <x-badge variant="warning">Archived</x-badge> @endif
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">None</div>
                    @endforelse
                </div>
            </div>
        </x-card>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Attachments">
            @can('attachments.upload')
                <form wire:submit="uploadAttachment" class="mb-4 flex items-center gap-2">
                    <input type="file" wire:model="uploadFile" class="block w-full text-xs text-slate-500">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">Upload</button>
                </form>
                @error('uploadFile') <p class="mb-2 text-xs text-rose-500">{{ $message }}</p> @enderror
            @endcan

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($assignment->attachments as $att)
                    <div class="flex items-center justify-between py-2 text-xs">
                        <div>
                            <div class="font-medium text-slate-800 dark:text-slate-200">{{ $att->original_name }}</div>
                            <div class="text-slate-400">{{ number_format($att->size_bytes / 1024, 1) }} KB · {{ $att->uploader?->name }}</div>
                        </div>
                        @can('attachments.download')
                            <a href="{{ route('attachments.download', $att->id) }}" class="font-medium text-indigo-600 hover:underline">Download</a>
                        @endcan
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No attachments uploaded.</p>
                @endforelse
            </div>
        </x-card>

        <x-card title="Comments">
            <form wire:submit="addComment" class="mb-4 space-y-2">
                <textarea wire:model="commentBody" rows="2" placeholder="Add a comment..."
                          class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
                @error('commentBody') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">Post Comment</button>
                </div>
            </form>

            <div class="space-y-3">
                @forelse($assignment->comments as $comment)
                    <div class="rounded-lg border border-slate-100 p-3 text-xs dark:border-slate-800">
                        <div class="flex justify-between text-slate-400">
                            <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $comment->author?->name }}</span>
                            <span>{{ $comment->created_at?->diffForHumans() }}</span>
                        </div>
                        <p class="mt-1 text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No comments yet.</p>
                @endforelse
            </div>
        </x-card>
    </div>
</div>
