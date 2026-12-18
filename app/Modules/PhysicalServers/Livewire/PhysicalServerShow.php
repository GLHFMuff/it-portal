<?php

namespace App\Modules\PhysicalServers\Livewire;

use App\Modules\PhysicalServers\Models\PhysicalServer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Server Details — Infrastructure')]
class PhysicalServerShow extends Component
{
    use AuthorizesRequests;

    public PhysicalServer $server;

    public function mount(PhysicalServer $server): void
    {
        $this->authorize('view', $server);
        $this->server = $server->load('virtualMachines');
    }

    public function render()
    {
        return view('modules.physical-servers.show');
    }
}
