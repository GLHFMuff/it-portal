<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physical_servers', function (Blueprint $table) {
            $table->id();
            $table->string('hostname')->unique();
            $table->string('asset_code', 64)->unique();
            $table->string('manufacturer', 120)->nullable();
            $table->string('model', 120)->nullable();
            $table->string('serial_number', 120)->nullable()->unique();
            $table->string('processor', 160)->nullable();
            $table->string('ram', 64)->nullable();
            $table->string('storage', 120)->nullable();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('operating_system', 120)->nullable();
            $table->string('location', 120)->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physical_servers');
    }
};
