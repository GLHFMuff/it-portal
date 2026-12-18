<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Members\Models\MemberProfile;
use App\Modules\Members\Services\MemberManagementService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3MembersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_it_manager_can_create_member_and_link_login_account(): void
    {
        $manager = User::factory()->create(['is_active' => true]);
        $manager->assignRole('IT Functional');

        $service = app(MemberManagementService::class);

        $member = $service->create([
            'employee_id' => 'EMP-101',
            'full_name' => 'Alex Rivera',
            'email' => 'alex.rivera@itportal.local',
            'department' => 'Infrastructure',
            'position' => 'Systems Engineer',
            'status' => 'active',
        ], $manager);

        $user = $service->createAndLinkAccount($member, 'Secret123!', ['IT Programmer'], $manager);

        $this->assertDatabaseHas('member_profiles', ['employee_id' => 'EMP-101', 'user_id' => $user->id]);
        $this->assertTrue($user->hasRole('IT Programmer'));

        $service->toggleAccountStatus($member->fresh('user'), $manager);
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($manager)->get(route('members.index'))->assertOk()->assertSee('Alex Rivera');
        $this->actingAs($manager)->get(route('members.show', $member->id))->assertOk()->assertSee('EMP-101');
    }

    public function test_it_staff_can_view_members_but_cannot_create_or_delete(): void
    {
        $staff = User::factory()->create(['is_active' => true]);
        $staff->assignRole('IT Programmer');

        $member = MemberProfile::create([
            'employee_id' => 'EMP-102',
            'full_name' => 'Jordan Lee',
            'email' => 'jordan.lee@itportal.local',
            'status' => 'active',
        ]);

        $this->actingAs($staff)->get(route('members.index'))->assertOk();
        $this->assertFalse($staff->can('create', MemberProfile::class));
        $this->assertFalse($staff->can('delete', $member));
    }
}
