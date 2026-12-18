<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('physical_servers', function (Blueprint $table) {
            $table->string('public_ip', 45)->nullable()->after('ip_address')->index();
        });

        Schema::table('virtual_machines', function (Blueprint $table) {
            $table->string('public_ip', 45)->nullable()->after('ip_address')->index();
        });
    }

    public function down(): void
    {
        Schema::table('physical_servers', function (Blueprint $table) {
            $table->dropIndex(['public_ip']);
            $table->dropColumn('public_ip');
        });

        Schema::table('virtual_machines', function (Blueprint $table) {
            $table->dropIndex(['public_ip']);
            $table->dropColumn('public_ip');
        });
    }
};
