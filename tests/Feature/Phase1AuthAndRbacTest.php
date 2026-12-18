<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\AccessControl\Services\UserManagementService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase1AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->get('/health')
            ->assertOk()
            ->assertJson(['status' => 'ok', 'database' => 'connected']);
    }

    public function test_active_user_can_sign_in_and_inactive_user_is_blocked(): void
    {
        $activeUser = User::factory()->create([
            'password' => Hash::make('Secret123!'),
            'is_active' => true,
        ]);
        $activeUser->assignRole('IT Programmer');

        $this->post('/login', [
            'username' => $activeUser->username,
            'password' => 'Secret123!',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($activeUser);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $inactiveUser = User::factory()->create([
            'password' => Hash::make('Secret123!'),
            'is_active' => false,
        ]);
        $inactiveUser->assignRole('IT Programmer');

        $this->post('/login', [
            'username' => $inactiveUser->username,
            'password' => 'Secret123!',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_unauthorized_users_cannot_access_access_control_routes(): void
    {
        $staff = User::factory()->create(['is_active' => true]);
        $staff->assignRole('IT Programmer');

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs($staff)
            ->get('/access-control/users')
            ->assertForbidden();

        $this->actingAs($staff)
            ->get('/access-control/roles')
            ->assertForbidden();

        $this->actingAs($staff)
            ->get('/settings')
            ->assertForbidden();
    }

    public function test_super_admin_can_access_all_phase1_routes(): void
    {
        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole('Super Admin');

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/access-control/users')->assertOk();
        $this->actingAs($admin)->get('/access-control/roles')->assertOk();
        $this->actingAs($admin)->get('/access-control/permissions')->assertOk();
        $this->actingAs($admin)->get('/activity-logs')->assertOk();
        $this->actingAs($admin)->get('/settings')->assertOk();
    }

    public function test_non_super_admin_cannot_assign_super_admin_role(): void
    {
        $manager = User::factory()->create(['is_active' => true]);
        $manager->assignRole('IT Functional');

        $service = app(UserManagementService::class);

        $this->expectException(AuthorizationException::class);

        $service->createUser([
            'name' => 'Escalated User',
            'email' => 'escalated@itportal.local',
            'password' => 'Secret123!',
            'is_active' => true,
        ], ['Super Admin'], $manager);
    }
}
