<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Assignments\Services\AssignmentService;
use App\Modules\Attachments\Services\AttachmentService;
use App\Modules\Members\Models\MemberProfile;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase4AssignmentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_assignment_supports_multiple_assignees_servers_vms_and_preserves_soft_deleted_history(): void
    {
        $lead = User::factory()->create(['is_active' => true]);
        $lead->assignRole('IT Lead');

        $member = MemberProfile::create([
            'employee_id' => 'EMP-201',
            'full_name' => 'Sam Taylor',
            'email' => 'sam@itportal.local',
            'status' => 'active',
        ]);

        $server = PhysicalServer::create(['hostname' => 'host-01', 'asset_code' => 'SRV-201', 'status' => 'active']);
        $vm = VirtualMachine::create(['physical_server_id' => $server->id, 'vm_name' => 'vm-01', 'cpu_cores' => 2, 'status' => 'running']);

        $service = app(AssignmentService::class);
        $assignment = $service->create([
            'title' => 'Patch Hypervisor & VM',
            'priority' => 'high',
            'status' => 'assigned',
        ], [$member->id, $member->id], [$server->id], [$vm->id], $lead);

        $this->assertCount(1, $assignment->assignees);
        $this->assertCount(1, $assignment->physicalServers);
        $this->assertCount(1, $assignment->virtualMachines);

        $server->delete();
        $assignment->refresh();
        $this->assertCount(1, $assignment->physicalServers);
    }

    public function test_it_staff_is_scoped_to_assigned_tasks_and_can_download_private_attachments(): void
    {
        Storage::fake('local');

        $lead = User::factory()->create(['is_active' => true]);
        $lead->assignRole('IT Lead');

        $staffUser = User::factory()->create(['is_active' => true]);
        $staffUser->assignRole('IT Programmer');
        $staffMember = MemberProfile::create([
            'user_id' => $staffUser->id,
            'employee_id' => 'EMP-202',
            'full_name' => 'Staff One',
            'email' => $staffUser->email,
            'status' => 'active',
        ]);

        $otherUser = User::factory()->create(['is_active' => true]);
        $otherUser->assignRole('IT Programmer');

        $service = app(AssignmentService::class);
        $assignedTask = $service->create(['title' => 'Assigned Task', 'status' => 'assigned'], [$staffMember->id], [], [], $lead);
        $unassignedTask = $service->create(['title' => 'Other Task', 'status' => 'open'], [], [], [], $lead);

        $attachment = app(AttachmentService::class)->upload(
            $assignedTask,
            UploadedFile::fake()->create('runbook.pdf', 100, 'application/pdf'),
            $lead
        );

        $this->actingAs($staffUser)->get(route('assignments.show', $assignedTask->id))->assertOk();
        $this->actingAs($staffUser)->get(route('assignments.show', $unassignedTask->id))->assertForbidden();
        $this->actingAs($staffUser)->get(route('attachments.download', $attachment->id))->assertOk();
        $this->actingAs($otherUser)->get(route('attachments.download', $attachment->id))->assertForbidden();
    }
}
