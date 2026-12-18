<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('members.index') }}" class="text-xs text-indigo-600 hover:underline">&larr; Back to IT Members</a>
            <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">{{ $member->full_name }}</h1>
            <p class="text-xs text-slate-500">{{ $member->employee_id }} · {{ $member->email }}</p>
        </div>
        <x-badge :variant="$member->status === 'active' ? 'success' : 'warning'">{{ ucfirst(str_replace('_', ' ', $member->status)) }}</x-badge>
    </div>

    <x-card title="Member Details">
        <dl class="grid gap-4 text-sm sm:grid-cols-3">
            <div><dt class="text-xs text-slate-500">Department</dt><dd class="font-medium">{{ $member->department ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Position</dt><dd class="font-medium">{{ $member->position ?? '—' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Phone</dt><dd class="font-medium">{{ $member->phone ?? '—' }}</dd></div>
            <div>
                <dt class="text-xs text-slate-500">Login Account</dt>
                <dd class="font-medium">
                    @if($member->user)
                        {{ $member->user->is_active ? 'Active' : 'Disabled' }} ({{ $member->user->roles->pluck('name')->implode(', ') }})
                    @else
                        Not linked
                    @endif
                </dd>
            </div>
        </dl>
    </x-card>

    <x-card title="Assignment History" subtitle="Active and completed tasks assigned to this member">
        <x-empty-state title="Assignments module coming in Phase 4" description="Individual assignment history will appear here once Assignments are enabled." />
    </x-card>
</div>
