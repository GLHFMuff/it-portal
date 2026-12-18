<?php

use App\Modules\AccessControl\Http\Controllers\AuthController;
use App\Modules\AccessControl\Livewire\PermissionsIndex;
use App\Modules\AccessControl\Livewire\RolesIndex;
use App\Modules\AccessControl\Livewire\UsersIndex;
use App\Modules\ActivityLogs\Livewire\ActivityLogsIndex;
use App\Modules\Assignments\Livewire\AssignmentShow;
use App\Modules\Assignments\Livewire\AssignmentsIndex;
use App\Modules\Attachments\Http\Controllers\AttachmentDownloadController;
use App\Modules\Dashboard\Livewire\DashboardOverview;
use App\Modules\Members\Livewire\MemberShow;
use App\Modules\Members\Livewire\MembersIndex;
use App\Modules\PhysicalServers\Livewire\PhysicalServerShow;
use App\Modules\PhysicalServers\Livewire\PhysicalServersIndex;
use App\Modules\SystemSettings\Livewire\SystemSettingsForm;
use App\Modules\VirtualMachines\Livewire\VirtualMachineShow;
use App\Modules\VirtualMachines\Livewire\VirtualMachinesIndex;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    try {
        DB::select('SELECT 1');

        return response()->json(['status' => 'ok', 'database' => 'connected']);
    } catch (\Throwable $e) {
        return response()->json(['status' => 'error', 'database' => 'disconnected'], 503);
    }
})->name('health');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', DashboardOverview::class)
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::prefix('access-control')->name('access-control.')->group(function (): void {
        Route::get('/users', UsersIndex::class)
            ->middleware('permission:users.manage')
            ->name('users');
        Route::get('/roles', RolesIndex::class)
            ->middleware('permission:roles.manage')
            ->name('roles');
        Route::get('/permissions', PermissionsIndex::class)
            ->middleware('permission:permissions.manage')
            ->name('permissions');
    });

    Route::get('/activity-logs', ActivityLogsIndex::class)
        ->middleware('permission:activity_logs.view')
        ->name('activity-logs.index');

    Route::get('/settings', SystemSettingsForm::class)
        ->middleware('permission:settings.view')
        ->name('settings.index');

    Route::prefix('infrastructure')->group(function (): void {
        Route::get('/servers', PhysicalServersIndex::class)
            ->middleware('permission:servers.view')
            ->name('servers.index');
        Route::get('/servers/{server}', PhysicalServerShow::class)
            ->middleware('permission:servers.view')
            ->name('servers.show');

        Route::get('/vms', VirtualMachinesIndex::class)
            ->middleware('permission:vms.view')
            ->name('vms.index');
        Route::get('/vms/{vm}', VirtualMachineShow::class)
            ->middleware('permission:vms.view')
            ->name('vms.show');
    });

    Route::get('/members', MembersIndex::class)
        ->middleware('permission:members.view')
        ->name('members.index');
    Route::get('/members/{member}', MemberShow::class)
        ->middleware('permission:members.view')
        ->name('members.show');

    Route::get('/assignments', AssignmentsIndex::class)
        ->middleware('permission:assignments.view')
        ->name('assignments.index');
    Route::get('/assignments/{assignment}', AssignmentShow::class)
        ->middleware('permission:assignments.view')
        ->name('assignments.show');

    Route::get('/attachments/{attachment}/download', AttachmentDownloadController::class)
        ->middleware('permission:attachments.download')
        ->name('attachments.download');
});
