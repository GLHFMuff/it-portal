<div class="space-y-6">
    @if($viewMode === 'programmer')
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">My Dashboard</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Your active assignments and upcoming deadlines.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <x-card>
                <div class="text-xs text-slate-500">Active Assignments</div>
                <div class="mt-1 text-3xl font-bold text-indigo-600">{{ $staffActiveAssignments->count() }}</div>
            </x-card>
            <x-card>
                <div class="text-xs text-slate-500">Completed Assignments</div>
                <div class="mt-1 text-3xl font-bold text-emerald-600">{{ $staffCompletedAssignments->count() }}</div>
            </x-card>
        </div>

        <x-card title="Active Assignments" subtitle="Tasks assigned to you that are currently open or in progress">
            @if($staffActiveAssignments->isEmpty())
                <x-empty-state title="No active assignments" description="You have no active assignments right now." />
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($staffActiveAssignments as $task)
                        <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <a href="{{ route('assignments.show', $task->id) }}" class="text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $task->title }}
                                </a>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                    @php $pVar = match($task->priority) { 'critical' => 'danger', 'high' => 'warning', 'medium' => 'info', default => 'neutral' }; @endphp
                                    <x-badge :variant="$pVar">{{ ucfirst($task->priority) }}</x-badge>
                                    <x-badge variant="info">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</x-badge>
                                </div>
                            </div>
                            <div class="text-xs {{ $task->isOverdue() ? 'font-semibold text-rose-600' : 'text-slate-500' }}">
                                {{ $task->due_date ? 'Due '.$task->due_date->format('Y-m-d') : 'No due date' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card title="Completed Assignments" subtitle="Your recently finished assignments">
            @if($staffCompletedAssignments->isEmpty())
                <p class="text-xs text-slate-500">No completed assignments yet.</p>
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($staffCompletedAssignments as $task)
                        <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <a href="{{ route('assignments.show', $task->id) }}" class="text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $task->title }}
                                </a>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                    <x-badge variant="success">Completed</x-badge>
                                </div>
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $task->completed_at ? 'Completed '.$task->completed_at->format('Y-m-d') : 'Completed' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    @elseif($viewMode === 'functional')
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Functional Dashboard</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Overview of active assignments, progress status, and assigned team members.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-card><div class="text-xs text-slate-500">Active</div><div class="mt-1 text-3xl font-bold text-indigo-600">{{ $functionalCounts['active'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">On Progress</div><div class="mt-1 text-3xl font-bold text-sky-600">{{ $functionalCounts['in_progress'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">On Hold</div><div class="mt-1 text-3xl font-bold text-amber-600">{{ $functionalCounts['on_hold'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">Review</div><div class="mt-1 text-3xl font-bold text-purple-600">{{ $functionalCounts['review'] }}</div></x-card>
        </div>

        <x-card title="Assignment Details" subtitle="Active tasks and assigned owners">
            @if($functionalTasks->isEmpty())
                <x-empty-state title="No active assignments" description="All assignments are currently completed or cancelled." />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Task</th>
                                <th class="px-4 py-3">Assigned To</th>
                                <th class="px-4 py-3">Priority</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Due Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($functionalTasks as $task)
                                <tr>
                                    <td class="px-4 py-3 font-medium">
                                        <a href="{{ route('assignments.show', $task->id) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                                        {{ $task->assignees->pluck('full_name')->implode(', ') ?: 'Unassigned' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @php $pVar = match($task->priority) { 'critical' => 'danger', 'high' => 'warning', 'medium' => 'info', default => 'neutral' }; @endphp
                                        <x-badge :variant="$pVar">{{ ucfirst($task->priority) }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-badge variant="info">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-xs {{ $task->isOverdue() ? 'font-semibold text-rose-600' : 'text-slate-500' }}">
                                        {{ $task->due_date?->format('Y-m-d') ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    @else
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Operations Dashboard</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Real-time overview of infrastructure, IT members, and active operations.</p>
        </div>

        <!-- 6 Dynamic KPI Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <x-card><div class="text-xs text-slate-500">Physical Servers</div><div class="mt-1 text-2xl font-bold">{{ $stats['total_servers'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">Virtual Machines</div><div class="mt-1 text-2xl font-bold">{{ $stats['total_vms'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">Active IT Members</div><div class="mt-1 text-2xl font-bold">{{ $stats['total_members'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">Active Assignments</div><div class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['active_assignments'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">Overdue</div><div class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['overdue_assignments'] }}</div></x-card>
            <x-card><div class="text-xs text-slate-500">Completed</div><div class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['completed_assignments'] }}</div></x-card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-card title="Assignment Distribution" subtitle="Current breakdown by status">
                @if($distribution->isEmpty())
                    <p class="text-xs text-slate-500">No assignments recorded yet.</p>
                @else
                    <div class="space-y-2">
                        @foreach($distribution as $status => $count)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                <x-badge variant="info">{{ $count }}</x-badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card title="Tasks by Member" subtitle="Active workload per IT member">
                @if($tasksByMember->isEmpty())
                    <p class="text-xs text-slate-500">No active IT members.</p>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($tasksByMember as $member)
                            <div class="flex items-center justify-between py-2 text-sm">
                                <div>
                                    <a href="{{ route('members.show', $member->id) }}" class="font-medium text-indigo-600 hover:underline">{{ $member->full_name }}</a>
                                    <span class="ml-2 text-xs text-slate-400">{{ $member->position ?? 'IT Staff' }}</span>
                                </div>
                                <x-badge :variant="$member->active_tasks_count > 0 ? 'warning' : 'neutral'">{{ $member->active_tasks_count }} active</x-badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-card title="Upcoming Deadlines" subtitle="Next due assignments">
                @if($upcomingDeadlines->isEmpty())
                    <p class="text-xs text-slate-500">No upcoming deadlines.</p>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($upcomingDeadlines as $task)
                            <div class="flex items-center justify-between py-2 text-sm">
                                <a href="{{ route('assignments.show', $task->id) }}" class="font-medium text-indigo-600 hover:underline">{{ $task->title }}</a>
                                <span class="text-xs {{ $task->isOverdue() ? 'font-semibold text-rose-600' : 'text-slate-500' }}">
                                    {{ $task->due_date?->format('Y-m-d') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card title="Recent Infrastructure Updates" subtitle="Latest server and VM changes">
                @if($infraUpdates->isEmpty())
                    <p class="text-xs text-slate-500">No infrastructure updates yet.</p>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($infraUpdates as $log)
                            <div class="flex items-center justify-between py-2 text-xs">
                                <span class="text-slate-700 dark:text-slate-200">{{ $log->description }}</span>
                                <span class="text-slate-400 whitespace-nowrap ml-2">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        <x-card title="Recent Activities" subtitle="Latest system-wide audit events">
            @if($recentActivities->isEmpty())
                <x-empty-state title="No activity yet" description="System events will appear here as actions are performed." />
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($recentActivities as $log)
                        <div class="flex items-center justify-between py-2.5 text-sm">
                            <div>
                                <span class="font-medium text-slate-900 dark:text-slate-100">{{ $log->description }}</span>
                                <span class="ml-2 text-xs text-slate-500">{{ $log->actor?->name ?? 'System' }}</span>
                            </div>
                            <span class="text-xs text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    @endif
</div>
