<?php

namespace App\Modules\Members\Livewire;

use App\Modules\Members\Models\MemberProfile;
use App\Modules\Members\Services\MemberManagementService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('IT Members — IT Operations Portal')]
class MembersIndex extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public bool $showModal = false;
    public bool $showAccountModal = false;
    public ?int $editingId = null;
    public ?int $accountMemberId = null;

    public string $employee_id = '';
    public string $full_name = '';
    public string $email = '';
    public string $department = '';
    public string $position = '';
    public string $phone = '';
    public string $status = 'active';

    public string $accountPassword = '';
    public array $accountRoles = ['IT Programmer'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorize('create', MemberProfile::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $member = MemberProfile::query()->findOrFail($id);
        $this->authorize('update', $member);

        $this->editingId = $member->id;
        $this->employee_id = $member->employee_id;
        $this->full_name = $member->full_name;
        $this->email = $member->email;
        $this->department = (string) $member->department;
        $this->position = (string) $member->position;
        $this->phone = (string) $member->phone;
        $this->status = $member->status;
        $this->showModal = true;
    }

    public function save(MemberManagementService $service): void
    {
        $validated = $this->validate([
            'employee_id' => ['required', 'string', 'max:64', 'unique:member_profiles,employee_id'.($this->editingId ? ','.$this->editingId : '')],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:member_profiles,email'.($this->editingId ? ','.$this->editingId : '')],
            'department' => ['nullable', 'string', 'max:120'],
            'position' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:32'],
            'status' => ['required', 'in:'.implode(',', MemberProfile::STATUSES)],
        ]);

        if ($this->editingId) {
            $member = MemberProfile::query()->findOrFail($this->editingId);
            $this->authorize('update', $member);
            $service->update($member, $validated, auth()->user());
            session()->flash('success', 'IT member updated.');
        } else {
            $this->authorize('create', MemberProfile::class);
            $service->create($validated, auth()->user());
            session()->flash('success', 'IT member created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function openCreateAccount(int $memberId): void
    {
        $this->authorize('users.manage');
        $this->accountMemberId = $memberId;
        $this->accountPassword = '';
        $this->accountRoles = ['IT Programmer'];
        $this->showAccountModal = true;
    }

    public function createAccount(MemberManagementService $service): void
    {
        $this->authorize('users.manage');
        $this->validate([
            'accountPassword' => ['required', 'string', 'min:8'],
            'accountRoles' => ['required', 'array', 'min:1'],
        ]);

        $member = MemberProfile::query()->findOrFail($this->accountMemberId);
        $service->createAndLinkAccount($member, $this->accountPassword, $this->accountRoles, auth()->user());

        $this->showAccountModal = false;
        session()->flash('success', "Login account created for {$member->full_name}.");
    }

    public function toggleAccount(int $memberId, MemberManagementService $service): void
    {
        $this->authorize('users.manage');
        $member = MemberProfile::query()->with('user')->findOrFail($memberId);
        $service->toggleAccountStatus($member, auth()->user());
        session()->flash('success', 'Account status updated.');
    }

    public function deleteMember(int $id, MemberManagementService $service): void
    {
        $member = MemberProfile::query()->findOrFail($id);
        $this->authorize('delete', $member);
        $service->delete($member, auth()->user());
        session()->flash('success', 'IT member archived.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->employee_id = '';
        $this->full_name = '';
        $this->email = '';
        $this->department = '';
        $this->position = '';
        $this->phone = '';
        $this->status = 'active';
        $this->resetValidation();
    }

    public function render()
    {
        $this->authorize('viewAny', MemberProfile::class);

        $members = MemberProfile::query()
            ->with('user.roles:id,name')
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('full_name', 'like', "%{$this->search}%")
                        ->orWhere('employee_id', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhere('department', 'like', "%{$this->search}%");
                });
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy('full_name')
            ->paginate(10);

        return view('modules.members.index', [
            'members' => $members,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }
}
