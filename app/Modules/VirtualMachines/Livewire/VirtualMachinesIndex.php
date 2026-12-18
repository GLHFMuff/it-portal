<?php

namespace App\Modules\VirtualMachines\Livewire;

use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use App\Modules\VirtualMachines\Services\VirtualMachineService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Virtual Machines — Infrastructure')]
class VirtualMachinesIndex extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';
    #[Url]
    public string $hostFilter = '';
    public string $statusFilter = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public ?int $physical_server_id = null;
    public string $vm_name = '';
    public string $hypervisor = '';
    public string $ip_address = '';
    public string $public_ip = '';
    public string $operating_system = '';
    public string $login_username = '';
    public string $login_password = '';
    public string $vm_directory = '';
    public int $cpu_cores = 2;
    public string $ram = '';
    public string $storage = '';
    public string $purpose = '';
    public string $status = 'running';
    public string $description = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingHostFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorize('create', VirtualMachine::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $vm = VirtualMachine::query()->findOrFail($id);
        $this->authorize('update', $vm);

        $this->editingId = $vm->id;
        $this->physical_server_id = $vm->physical_server_id;
        $this->vm_name = $vm->vm_name;
        $this->hypervisor = (string) $vm->hypervisor;
        $this->ip_address = (string) $vm->ip_address;
        $this->public_ip = (string) $vm->public_ip;
        $this->operating_system = (string) $vm->operating_system;
        $this->login_username = (string) $vm->login_username;
        $this->login_password = (string) $vm->login_password;
        $this->vm_directory = (string) $vm->vm_directory;
        $this->cpu_cores = $vm->cpu_cores;
        $this->ram = (string) $vm->ram;
        $this->storage = (string) $vm->storage;
        $this->purpose = (string) $vm->purpose;
        $this->status = $vm->status;
        $this->description = (string) $vm->description;
        $this->showModal = true;
    }

    public function save(VirtualMachineService $service): void
    {
        $validated = $this->validate([
            'physical_server_id' => ['required', 'exists:physical_servers,id'],
            'vm_name' => ['required', 'string', 'max:255'],
            'hypervisor' => ['nullable', 'string', 'max:64'],
            'ip_address' => ['nullable', 'ip'],
            'public_ip' => ['nullable', 'string', 'max:120'],
            'operating_system' => ['nullable', 'string', 'max:120'],
            'login_username' => ['nullable', 'string', 'max:120'],
            'login_password' => ['nullable', 'string', 'max:255'],
            'vm_directory' => ['nullable', 'string', 'max:255'],
            'cpu_cores' => ['required', 'integer', 'min:1', 'max:256'],
            'ram' => ['nullable', 'string', 'max:64'],
            'storage' => ['nullable', 'string', 'max:120'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:'.implode(',', VirtualMachine::STATUSES)],
            'description' => ['nullable', 'string'],
        ]);

        if ($this->editingId && $validated['login_password'] === '') {
            unset($validated['login_password']);
        }

        if ($this->editingId) {
            $vm = VirtualMachine::query()->findOrFail($this->editingId);
            $this->authorize('update', $vm);
            $service->update($vm, $validated, auth()->user());
            session()->flash('success', 'Virtual machine updated.');
        } else {
            $this->authorize('create', VirtualMachine::class);
            $service->create($validated, auth()->user());
            session()->flash('success', 'Virtual machine created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function deleteVm(int $id, VirtualMachineService $service): void
    {
        $vm = VirtualMachine::query()->findOrFail($id);
        $this->authorize('delete', $vm);
        $service->delete($vm, auth()->user());
        session()->flash('success', 'Virtual machine archived.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->physical_server_id = null;
        $this->vm_name = '';
        $this->hypervisor = '';
        $this->ip_address = '';
        $this->public_ip = '';
        $this->operating_system = '';
        $this->login_username = '';
        $this->login_password = '';
        $this->vm_directory = '';
        $this->cpu_cores = 2;
        $this->ram = '';
        $this->storage = '';
        $this->purpose = '';
        $this->status = 'running';
        $this->description = '';
        $this->resetValidation();
    }

    public function render()
    {
        $this->authorize('viewAny', VirtualMachine::class);

        $vms = VirtualMachine::query()
            ->with('physicalServer:id,hostname,asset_code')
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('vm_name', 'like', "%{$this->search}%")
                        ->orWhere('ip_address', 'like', "%{$this->search}%")
                        ->orWhere('purpose', 'like', "%{$this->search}%");
                });
            })
            ->when($this->hostFilter !== '', fn ($q) => $q->where('physical_server_id', $this->hostFilter))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy('vm_name')
            ->paginate(10);

        $hosts = PhysicalServer::query()->orderBy('hostname')->get(['id', 'hostname']);

        return view('modules.virtual-machines.index', [
            'vms' => $vms,
            'hosts' => $hosts,
        ]);
    }
}
