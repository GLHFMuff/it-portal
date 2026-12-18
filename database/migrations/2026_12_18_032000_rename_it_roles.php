<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')->where('name', 'IT Manager')->update(['name' => 'IT Functional']);
        DB::table('roles')->where('name', 'IT Staff')->update(['name' => 'IT Programmer']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        DB::table('roles')->where('name', 'IT Functional')->update(['name' => 'IT Manager']);
        DB::table('roles')->where('name', 'IT Programmer')->update(['name' => 'IT Staff']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
