<?php

namespace App\Modules\AccessControl\Livewire;

use App\Models\User;
use App\Modules\AccessControl\Services\UserManagementService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Users — Access Control')]
class UsersIndex extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public ?int $editingUserId = null;

    public string $name = '';
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public bool $is_active = true;
    public array $selectedRoles = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorize('create', User::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $userId): void
    {
        $user = User::query()->with('roles')->findOrFail($userId);
        $this->authorize('update', $user);

        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->username = (string) $user->username;
        $this->email = $user->email;
        $this->password = '';
        $this->is_active = (bool) $user->is_active;
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        $this->showModal = true;
    }

    public function save(UserManagementService $service): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:64', 'alpha_dash', 'unique:users,username'.($this->editingUserId ? ','.$this->editingUserId : '')],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'.($this->editingUserId ? ','.$this->editingUserId : '')],
            'password' => [$this->editingUserId ? 'nullable' : 'required', 'string', 'min:8'],
            'is_active' => ['boolean'],
            'selectedRoles' => ['required', 'array', 'min:1'],
        ];

        $validated = $this->validate($rules);
        $actor = auth()->user();

        if ($this->editingUserId) {
            $target = User::query()->findOrFail($this->editingUserId);
            $this->authorize('update', $target);
            $service->updateUser($target, $validated, $this->selectedRoles, $actor);
            session()->flash('success', 'User updated successfully.');
        } else {
            $this->authorize('create', User::class);
            $service->createUser($validated, $this->selectedRoles, $actor);
            session()->flash('success', 'User created successfully.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function deleteUser(int $userId, UserManagementService $service): void
    {
        $target = User::query()->findOrFail($userId);
        $this->authorize('delete', $target);

        $service->deleteUser($target, auth()->user());
        session()->flash('success', 'User deleted successfully.');
    }

    private function resetForm(): void
    {
        $this->editingUserId = null;
        $this->name = '';
        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->is_active = true;
        $this->selectedRoles = ['IT Programmer'];
        $this->resetValidation();
    }

    public function render()
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with('roles:id,name')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10);

        $roles = Role::query()->orderBy('name')->get();

        return view('modules.access-control.users-index', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }
}
