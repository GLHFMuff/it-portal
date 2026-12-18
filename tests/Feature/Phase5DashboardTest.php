<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Assignments\Services\AssignmentService;
use App\Modules\Dashboard\Services\DashboardQueryService;
use App\Modules\Members\Models\MemberProfile;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dashboard_calculates_dynamic_statistics_and_renders(): void
    {
        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole('Super Admin');

        $server = PhysicalServer::create(['hostname' => 'srv-dash-1', 'asset_code' => 'SRV-D1', 'status' => 'active']);
        VirtualMachine::create(['physical_server_id' => $server->id, 'vm_name' => 'vm-dash-1', 'cpu_cores' => 2, 'status' => 'running']);
        $member = MemberProfile::create(['employee_id' => 'EMP-D1', 'full_name' => 'Dash Member', 'email' => 'dash@itportal.local', 'status' => 'active']);

        $assignmentService = app(AssignmentService::class);
        $assignmentService->create(['title' => 'Active Overdue', 'status' => 'in_progress', 'due_date' => now()->subDay()->toDateString()], [$member->id], [$server->id], [], $admin);
        $assignmentService->create(['title' => 'Completed Task', 'status' => 'completed'], [$member->id], [], [], $admin);

        $stats = app(DashboardQueryService::class)->getStatistics();

        $this->assertEquals(1, $stats['total_servers']);
        $this->assertEquals(1, $stats['total_vms']);
        $this->assertEquals(1, $stats['total_members']);
        $this->assertEquals(1, $stats['active_assignments']);
        $this->assertEquals(1, $stats['overdue_assignments']);
        $this->assertEquals(1, $stats['completed_assignments']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Active Overdue')
            ->assertSee('Dash Member');
    }

    public function test_staff_dashboard_shows_only_their_active_assignments(): void
    {
        $lead = User::factory()->create(['is_active' => true]);
        $lead->assignRole('IT Lead');

        $staff = User::factory()->create(['is_active' => true]);
        $staff->assignRole('IT Programmer');
        $member = MemberProfile::create([
            'user_id' => $staff->id,
            'employee_id' => 'EMP-S1',
            'full_name' => 'Staff Dash',
            'email' => $staff->email,
            'status' => 'active',
        ]);

        $service = app(AssignmentService::class);
        $service->create(['title' => 'My Active Task', 'status' => 'in_progress'], [$member->id], [], [], $lead);
        $service->create(['title' => 'Other Person Task', 'status' => 'open'], [], [], [], $lead);

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My Dashboard')
            ->assertSee('My Active Task')
            ->assertDontSee('Other Person Task')
            ->assertDontSee('Operations Dashboard');
    }
}
