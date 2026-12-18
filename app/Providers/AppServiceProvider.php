<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Modules\Attachments\Contracts\AttachmentStorageInterface::class,
            \App\Modules\Attachments\Services\LocalPrivateAttachmentStorage::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
            DB::statement('PRAGMA busy_timeout = 5000;');
        }

        RateLimiter::for('login', function (Request $request) {
            $username = (string) $request->input('username');

            return Limit::perMinute(5)->by(strtolower($username).'|'.$request->ip());
        });

        Gate::policy(\App\Models\User::class, \App\Modules\AccessControl\Policies\UserPolicy::class);
        Gate::policy(\Spatie\Permission\Models\Role::class, \App\Modules\AccessControl\Policies\RolePolicy::class);
        Gate::policy(\App\Modules\PhysicalServers\Models\PhysicalServer::class, \App\Modules\PhysicalServers\Policies\PhysicalServerPolicy::class);
        Gate::policy(\App\Modules\VirtualMachines\Models\VirtualMachine::class, \App\Modules\VirtualMachines\Policies\VirtualMachinePolicy::class);
        Gate::policy(\App\Modules\Members\Models\MemberProfile::class, \App\Modules\Members\Policies\MemberProfilePolicy::class);
        Gate::policy(\App\Modules\Assignments\Models\Assignment::class, \App\Modules\Assignments\Policies\AssignmentPolicy::class);

        Gate::before(function ($user, string $ability) {
            if (method_exists($user, 'hasRole') && $user->is_active && $user->hasRole('Super Admin')) {
                return true;
            }

            return null;
        });
    }
}
