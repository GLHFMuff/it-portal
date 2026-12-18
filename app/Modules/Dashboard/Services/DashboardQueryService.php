<?php

namespace App\Modules\Dashboard\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Models\ActivityLog;
use App\Modules\Assignments\Models\Assignment;
use App\Modules\Members\Models\MemberProfile;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use Illuminate\Support\Collection;

class DashboardQueryService
{
    public function getStatistics(): array
    {
        return [
            'total_servers' => PhysicalServer::query()->count(),
            'total_vms' => VirtualMachine::query()->count(),
            'total_members' => MemberProfile::query()->where('status', 'active')->count(),
            'active_assignments' => Assignment::query()
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
            'overdue_assignments' => Assignment::query()
                ->whereDate('due_date', '<', today())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
            'completed_assignments' => Assignment::query()
                ->where('status', 'completed')
                ->count(),
        ];
    }

    public function getAssignmentDistribution(): Collection
    {
        return Assignment::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
    }

    public function getTasksByMember(int $limit = 6): Collection
    {
        return MemberProfile::query()
            ->where('status', 'active')
            ->withCount(['assignments as active_tasks_count' => function ($q) {
                $q->whereNotIn('status', ['completed', 'cancelled']);
            }])
            ->orderByDesc('active_tasks_count')
            ->limit($limit)
            ->get(['id', 'full_name', 'position']);
    }

    public function getUpcomingDeadlines(int $limit = 5): Collection
    {
        return Assignment::query()
            ->whereNotNull('due_date')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->limit($limit)
            ->get(['id', 'title', 'priority', 'status', 'due_date']);
    }

    public function getRecentInfrastructureUpdates(int $limit = 5): Collection
    {
        return ActivityLog::query()
            ->with('actor:id,name')
            ->whereIn('module', ['physical_servers', 'virtual_machines'])
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    public function getRecentActivities(int $limit = 8): Collection
    {
        return ActivityLog::query()
            ->with('actor:id,name')
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    public function getStaffActiveAssignments(User $user): Collection
    {
        $memberId = $user->memberProfile?->id;

        return Assignment::query()
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->where(function ($q) use ($user, $memberId) {
                $q->where('created_by', $user->id);
                if ($memberId) {
                    $q->orWhereHas('assignees', fn ($a) => $a->where('member_profiles.id', $memberId));
                }
            })
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->latest()
            ->get(['id', 'title', 'priority', 'status', 'due_date']);
    }

    public function getStaffCompletedAssignments(User $user, int $limit = 10): Collection
    {
        $memberId = $user->memberProfile?->id;

        return Assignment::query()
            ->where('status', 'completed')
            ->where(function ($q) use ($user, $memberId) {
                $q->where('created_by', $user->id);
                if ($memberId) {
                    $q->orWhereHas('assignees', fn ($a) => $a->where('member_profiles.id', $memberId));
                }
            })
            ->latest('completed_at')
            ->limit($limit)
            ->get(['id', 'title', 'priority', 'status', 'completed_at']);
    }

    public function getFunctionalAssignmentOverview(): array
    {
        $tasks = Assignment::query()
            ->with('assignees:id,full_name')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->latest()
            ->get(['id', 'title', 'priority', 'status', 'due_date']);

        return [
            'counts' => [
                'active' => $tasks->count(),
                'in_progress' => $tasks->where('status', 'in_progress')->count(),
                'on_hold' => $tasks->where('status', 'on_hold')->count(),
                'review' => $tasks->where('status', 'review')->count(),
            ],
            'tasks' => $tasks,
        ];
    }
}
