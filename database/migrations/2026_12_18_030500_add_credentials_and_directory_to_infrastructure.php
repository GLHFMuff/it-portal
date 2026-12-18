<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('physical_servers', function (Blueprint $table) {
            $table->string('login_username', 120)->nullable()->after('operating_system');
            $table->text('login_password')->nullable()->after('login_username');
        });

        Schema::table('virtual_machines', function (Blueprint $table) {
            $table->string('login_username', 120)->nullable()->after('operating_system');
            $table->text('login_password')->nullable()->after('login_username');
            $table->string('vm_directory')->nullable()->after('login_password');
        });
    }

    public function down(): void
    {
        Schema::table('physical_servers', function (Blueprint $table) {
            $table->dropColumn(['login_username', 'login_password']);
        });

        Schema::table('virtual_machines', function (Blueprint $table) {
            $table->dropColumn(['login_username', 'login_password', 'vm_directory']);
        });
    }
};
