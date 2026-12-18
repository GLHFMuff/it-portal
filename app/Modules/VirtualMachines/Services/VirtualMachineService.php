<?php

namespace App\Modules\VirtualMachines\Services;

use App\Models\User;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use Illuminate\Support\Facades\DB;

class VirtualMachineService
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function create(array $data, User $actor): VirtualMachine
    {
        return DB::transaction(function () use ($data, $actor): VirtualMachine {
            $vm = VirtualMachine::create($data);

            $this->logger->log(
                'virtual_machines',
                'created',
                "Created virtual machine {$vm->vm_name}",
                subject: $vm,
                properties: ['physical_server_id' => $vm->physical_server_id],
                actorId: $actor->id
            );

            return $vm;
        });
    }

    public function update(VirtualMachine $vm, array $data, User $actor): VirtualMachine
    {
        return DB::transaction(function () use ($vm, $data, $actor): VirtualMachine {
            $vm->update($data);

            $this->logger->log(
                'virtual_machines',
                'updated',
                "Updated virtual machine {$vm->vm_name}",
                subject: $vm,
                properties: ['status' => $vm->status, 'physical_server_id' => $vm->physical_server_id],
                actorId: $actor->id
            );

            return $vm;
        });
    }

    public function delete(VirtualMachine $vm, User $actor): void
    {
        DB::transaction(function () use ($vm, $actor): void {
            $name = $vm->vm_name;
            $vm->delete();

            $this->logger->log(
                'virtual_machines',
                'deleted',
                "Archived virtual machine {$name}",
                subject: $vm,
                actorId: $actor->id
            );
        });
    }
}
