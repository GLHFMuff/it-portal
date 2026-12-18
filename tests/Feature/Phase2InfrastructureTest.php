<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\PhysicalServers\Services\PhysicalServerService;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use App\Modules\VirtualMachines\Services\VirtualMachineService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2InfrastructureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_it_lead_can_create_server_and_assign_vm(): void
    {
        $lead = User::factory()->create(['is_active' => true]);
        $lead->assignRole('IT Lead');

        $serverService = app(PhysicalServerService::class);
        $vmService = app(VirtualMachineService::class);

        $server = $serverService->create([
            'hostname' => 'pve-node-01',
            'asset_code' => 'SRV-001',
            'ip_address' => '10.0.10.11',
            'status' => 'active',
        ], $lead);

        $vm = $vmService->create([
            'physical_server_id' => $server->id,
            'vm_name' => 'app-prod-01',
            'hypervisor' => 'Proxmox',
            'cpu_cores' => 4,
            'ram' => '16 GB',
            'status' => 'running',
        ], $lead);

        $this->assertDatabaseHas('physical_servers', ['hostname' => 'pve-node-01']);
        $this->assertDatabaseHas('virtual_machines', ['vm_name' => 'app-prod-01', 'physical_server_id' => $server->id]);
        $this->assertEquals($server->id, $vm->physicalServer->id);

        $this->actingAs($lead)->get(route('servers.index'))->assertOk();
        $this->actingAs($lead)->get(route('servers.show', $server->id))->assertOk()->assertSee('app-prod-01');
        $this->actingAs($lead)->get(route('vms.index'))->assertOk();
        $this->actingAs($lead)->get(route('vms.show', $vm->id))->assertOk()->assertSee('pve-node-01');
    }

    public function test_viewer_can_view_infrastructure_but_cannot_create_or_delete(): void
    {
        $viewer = User::factory()->create(['is_active' => true]);
        $viewer->assignRole('Viewer');

        $server = PhysicalServer::create([
            'hostname' => 'esxi-01',
            'asset_code' => 'SRV-002',
            'status' => 'active',
        ]);

        $vm = VirtualMachine::create([
            'physical_server_id' => $server->id,
            'vm_name' => 'db-01',
            'cpu_cores' => 8,
            'status' => 'running',
        ]);

        $this->actingAs($viewer)->get(route('servers.index'))->assertOk();
        $this->actingAs($viewer)->get(route('vms.index'))->assertOk();

        $this->assertFalse($viewer->can('create', PhysicalServer::class));
        $this->assertFalse($viewer->can('delete', $server));
        $this->assertFalse($viewer->can('create', VirtualMachine::class));
        $this->assertFalse($viewer->can('delete', $vm));
    }
}
