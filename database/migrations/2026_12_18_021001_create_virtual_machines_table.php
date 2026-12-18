<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('virtual_machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('physical_server_id')->constrained('physical_servers')->restrictOnDelete();
            $table->string('vm_name');
            $table->string('hypervisor', 64)->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('operating_system', 120)->nullable();
            $table->unsignedInteger('cpu_cores')->default(2);
            $table->string('ram', 64)->nullable();
            $table->string('storage', 120)->nullable();
            $table->string('purpose')->nullable();
            $table->string('status', 32)->default('running')->index();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['physical_server_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('virtual_machines');
    }
};
