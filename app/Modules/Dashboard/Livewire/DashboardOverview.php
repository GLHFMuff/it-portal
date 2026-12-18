<?php

namespace App\Modules\Dashboard\Livewire;

use App\Modules\Dashboard\Services\DashboardQueryService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard — IT Operations Portal')]
class DashboardOverview extends Component
{
    public function render(DashboardQueryService $service)
    {
        $user = auth()->user();

        if ($user->hasRole('IT Programmer') && ! $user->can('assignments.view_all')) {
            return view('modules.dashboard.overview', [
                'viewMode' => 'programmer',
                'staffActiveAssignments' => $service->getStaffActiveAssignments($user),
                'staffCompletedAssignments' => $service->getStaffCompletedAssignments($user),
            ]);
        }

        if ($user->hasRole('IT Functional') && ! $user->hasRole('Super Admin')) {
            $functional = $service->getFunctionalAssignmentOverview();

            return view('modules.dashboard.overview', [
                'viewMode' => 'functional',
                'functionalCounts' => $functional['counts'],
                'functionalTasks' => $functional['tasks'],
            ]);
        }

        return view('modules.dashboard.overview', [
            'viewMode' => 'enterprise',
            'stats' => $service->getStatistics(),
            'distribution' => $service->getAssignmentDistribution(),
            'tasksByMember' => $service->getTasksByMember(),
            'upcomingDeadlines' => $service->getUpcomingDeadlines(),
            'infraUpdates' => $service->getRecentInfrastructureUpdates(),
            'recentActivities' => $service->getRecentActivities(),
        ]);
    }
}
