<?php

namespace App\Modules\ActivityLogs\Livewire;

use App\Modules\ActivityLogs\Models\ActivityLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Activity Logs — IT Operations Portal')]
class ActivityLogsIndex extends Component
{
    use WithPagination;

    public string $module = '';
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingModule(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        abort_unless(auth()->user()->can('activity_logs.view'), 403);

        $logs = ActivityLog::query()
            ->with('actor:id,name,email')
            ->when($this->module !== '', fn ($q) => $q->where('module', $this->module))
            ->when($this->search !== '', fn ($q) => $q->where('description', 'like', "%{$this->search}%"))
            ->latest('created_at')
            ->paginate(15);

        $modules = ActivityLog::query()->select('module')->distinct()->pluck('module');

        return view('modules.activity-logs.index', [
            'logs' => $logs,
            'modules' => $modules,
        ]);
    }
}
