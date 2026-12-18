<?php

namespace App\Modules\VirtualMachines\Livewire;

use App\Modules\VirtualMachines\Models\VirtualMachine;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('VM Details — Infrastructure')]
class VirtualMachineShow extends Component
{
    use AuthorizesRequests;

    public VirtualMachine $vm;

    public function mount(VirtualMachine $vm): void
    {
        $this->authorize('view', $vm);
        $this->vm = $vm->load('physicalServer');
    }

    public function render()
    {
        return view('modules.virtual-machines.show');
    }
}
