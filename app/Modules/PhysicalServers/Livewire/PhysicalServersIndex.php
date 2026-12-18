<?php

namespace App\Modules\PhysicalServers\Livewire;

use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\PhysicalServers\Services\PhysicalServerService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Physical Servers — Infrastructure')]
class PhysicalServersIndex extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public string $hostname = '';
    public string $asset_code = '';
    public string $manufacturer = '';
    public string $model = '';
    public string $serial_number = '';
    public string $processor = '';
    public string $ram = '';
    public string $storage = '';
    public string $ip_address = '';
    public string $public_ip = '';
    public string $operating_system = '';
    public string $login_username = '';
    public string $login_password = '';
    public string $location = '';
    public string $status = 'active';
    public string $description = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorize('create', PhysicalServer::class);
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $server = PhysicalServer::query()->findOrFail($id);
        $this->authorize('update', $server);

        $this->editingId = $server->id;
        $this->hostname = $server->hostname;
        $this->asset_code = $server->asset_code;
        $this->manufacturer = (string) $server->manufacturer;
        $this->model = (string) $server->model;
        $this->serial_number = (string) $server->serial_number;
        $this->processor = (string) $server->processor;
        $this->ram = (string) $server->ram;
        $this->storage = (string) $server->storage;
        $this->ip_address = (string) $server->ip_address;
        $this->public_ip = (string) $server->public_ip;
        $this->operating_system = (string) $server->operating_system;
        $this->login_username = (string) $server->login_username;
        $this->login_password = (string) $server->login_password;
        $this->location = (string) $server->location;
        $this->status = $server->status;
        $this->description = (string) $server->description;
        $this->showModal = true;
    }

    public function save(PhysicalServerService $service): void
    {
        $validated = $this->validate([
            'hostname' => ['required', 'string', 'max:255', 'unique:physical_servers,hostname'.($this->editingId ? ','.$this->editingId : '')],
            'asset_code' => ['required', 'string', 'max:64', 'unique:physical_servers,asset_code'.($this->editingId ? ','.$this->editingId : '')],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'model' => ['nullable', 'string', 'max:120'],
            'serial_number' => ['nullable', 'string', 'max:120', 'unique:physical_servers,serial_number'.($this->editingId ? ','.$this->editingId : '')],
            'processor' => ['nullable', 'string', 'max:160'],
            'ram' => ['nullable', 'string', 'max:64'],
            'storage' => ['nullable', 'string', 'max:120'],
            'ip_address' => ['nullable', 'ip'],
            'public_ip' => ['nullable', 'string', 'max:120'],
            'operating_system' => ['nullable', 'string', 'max:120'],
            'login_username' => ['nullable', 'string', 'max:120'],
            'login_password' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:'.implode(',', PhysicalServer::STATUSES)],
            'description' => ['nullable', 'string'],
        ]);

        if ($validated['serial_number'] === '') {
            $validated['serial_number'] = null;
        }
        if ($this->editingId && $validated['login_password'] === '') {
            unset($validated['login_password']);
        }

        if ($this->editingId) {
            $server = PhysicalServer::query()->findOrFail($this->editingId);
            $this->authorize('update', $server);
            $service->update($server, $validated, auth()->user());
            session()->flash('success', 'Physical server updated.');
        } else {
            $this->authorize('create', PhysicalServer::class);
            $service->create($validated, auth()->user());
            session()->flash('success', 'Physical server created.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function deleteServer(int $id, PhysicalServerService $service): void
    {
        $server = PhysicalServer::query()->findOrFail($id);
        $this->authorize('delete', $server);
        $service->delete($server, auth()->user());
        session()->flash('success', 'Physical server archived.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->hostname = '';
        $this->asset_code = '';
        $this->manufacturer = '';
        $this->model = '';
        $this->serial_number = '';
        $this->processor = '';
        $this->ram = '';
        $this->storage = '';
        $this->ip_address = '';
        $this->public_ip = '';
        $this->operating_system = '';
        $this->login_username = '';
        $this->login_password = '';
        $this->location = '';
        $this->status = 'active';
        $this->description = '';
        $this->resetValidation();
    }

    public function render(PhysicalServerService $service)
    {
        $this->authorize('viewAny', PhysicalServer::class);

        $servers = PhysicalServer::query()
            ->withCount('virtualMachines')
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('hostname', 'like', "%{$this->search}%")
                        ->orWhere('asset_code', 'like', "%{$this->search}%")
                        ->orWhere('ip_address', 'like', "%{$this->search}%")
                        ->orWhere('location', 'like', "%{$this->search}%");
                });
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy('hostname')
            ->paginate(10);

        return view('modules.physical-servers.index', [
            'servers' => $servers,
            'stats' => $service->getStatistics(),
        ]);
    }
}
