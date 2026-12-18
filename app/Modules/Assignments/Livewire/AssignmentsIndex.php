<?php

namespace App\Modules\Assignments\Livewire;

use App\Modules\Assignments\Models\Assignment;
use App\Modules\Assignments\Services\AssignmentService;
use App\Modules\Members\Models\MemberProfile;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Assignments — IT Operations Portal')]
class AssignmentsIndex extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $priorityFilter = '';
    public string $serverFilter = '';
    public string $vmFilter = '';
    public bool $onlyOverdue = false;

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $title = '';
    public string $description = '';
    public string $priority = 'medium';
    public string $status = 'open';
    public string $due_date = '';
    public array $selectedAssignees = [];
    public array $selectedServers = [];
    public array $selectedVms = [];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingPriorityFilter(): void { $this->resetPage(); }
    public function updatingServerFilter(): void { $this->resetPage(); }
    public function updatingVmFilter(): void { $this->resetPage(); }
    public function updatingOnlyOverdue(): void { $this->resetPage(); }

    public function updatedSelectedServers(): void
    {
        if (empty($this->selectedServers)) {
            $this->selectedVms = [];

            return;
        }

        $validVmIds = VirtualMachine::query()
            ->whereIn('physical_server_id', array_map('intval', $this->selectedServers))
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();

        $this->selectedVms = array_values(array_intersect($this->selectedVms, $validVmIds));
    }

    public function openCreate(): void
    {
        $this->authorize('create', Assignment::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $assignment = Assignment::query()->with(['assignees', 'physicalServers', 'virtualMachines'])->findOrFail($id);
        $this->authorize('update', $assignment);

        $this->editingId = $assignment->id;
        $this->title = $assignment->title;
        $this->description = (string) $assignment->description;
        $this->priority = $assignment->priority;
        $this->status = $assignment->status;
        $this->due_date = $assignment->due_date?->format('Y-m-d') ?? '';
        $this->selectedAssignees = $assignment->assignees->pluck('id')->map(fn ($v) => (string) $v)->toArray();
        $this->selectedServers = $assignment->physicalServers->pluck('id')->map(fn ($v) => (string) $v)->toArray();
        $this->selectedVms = $assignment->virtualMachines->pluck('id')->map(fn ($v) => (string) $v)->toArray();
        $this->showModal = true;
    }

    public function save(AssignmentService $service): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:'.implode(',', Assignment::PRIORITIES)],
            'status' => ['required', 'in:'.implode(',', Assignment::STATUSES)],
            'due_date' => ['nullable', 'date'],
            'selectedAssignees' => ['array'],
            'selectedServers' => ['array'],
            'selectedVms' => ['array'],
        ]);

        $assigneeIds = array_map('intval', $this->selectedAssignees);
        $serverIds = array_map('intval', $this->selectedServers);
        $vmIds = array_map('intval', $this->selectedVms);

        if ($this->editingId) {
            $assignment = Assignment::query()->findOrFail($this->editingId);
            $this->authorize('update', $assignment);
            $service->update($assignment, $validated, $assigneeIds, $serverIds, $vmIds, auth()->user());
            session()->flash('success', 'Assignment updated.');
        } else {
            $this->authorize('create', Assignment::class);
            $service->create($validated, $assigneeIds, $serverIds, $vmIds, auth()->user());
            session()->flash('success', 'Assignment created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function deleteAssignment(int $id, AssignmentService $service): void
    {
        $assignment = Assignment::query()->findOrFail($id);
        $this->authorize('delete', $assignment);
        $service->delete($assignment, auth()->user());
        session()->flash('success', 'Assignment archived.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->title = '';
        $this->description = '';
        $this->priority = 'medium';
        $this->status = 'open';
        $this->due_date = '';
        $this->selectedAssignees = [];
        $this->selectedServers = [];
        $this->selectedVms = [];
        $this->resetValidation();
    }

    public function render()
    {
        $this->authorize('viewAny', Assignment::class);
        $user = auth()->user();

        $query = Assignment::query()
            ->with(['creator:id,name', 'assignees:id,full_name', 'physicalServers:id,hostname', 'virtualMachines:id,vm_name'])
            ->when(! $user->can('assignments.view_all'), function ($q) use ($user) {
                $memberId = $user->memberProfile?->id;
                $q->where(function ($sub) use ($user, $memberId) {
                    $sub->where('created_by', $user->id);
                    if ($memberId) {
                        $sub->orWhereHas('assignees', fn ($a) => $a->where('member_profiles.id', $memberId));
                    }
                });
            })
            ->when($this->search !== '', fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->priorityFilter !== '', fn ($q) => $q->where('priority', $this->priorityFilter))
            ->when($this->serverFilter !== '', fn ($q) => $q->whereHas('physicalServers', fn ($s) => $s->where('physical_servers.id', $this->serverFilter)))
            ->when($this->vmFilter !== '', fn ($q) => $q->whereHas('virtualMachines', fn ($v) => $v->where('virtual_machines.id', $this->vmFilter)))
            ->when($this->onlyOverdue, fn ($q) => $q->whereDate('due_date', '<', today())->whereNotIn('status', ['completed', 'cancelled']))
            ->latest();

        $availableVms = empty($this->selectedServers)
            ? collect()
            : VirtualMachine::query()
                ->with('physicalServer:id,hostname')
                ->whereIn('physical_server_id', array_map('intval', $this->selectedServers))
                ->orderBy('vm_name')
                ->get(['id', 'vm_name', 'physical_server_id']);

        return view('modules.assignments.index', [
            'assignments' => $query->paginate(10),
            'members' => MemberProfile::query()->where('status', 'active')->orderBy('full_name')->get(['id', 'full_name', 'employee_id']),
            'servers' => PhysicalServer::query()->orderBy('hostname')->get(['id', 'hostname', 'asset_code']),
            'vms' => VirtualMachine::query()->with('physicalServer:id,hostname')->orderBy('vm_name')->get(['id', 'vm_name', 'physical_server_id']),
            'availableVms' => $availableVms,
        ]);
    }
}
