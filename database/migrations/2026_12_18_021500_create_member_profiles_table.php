<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('employee_id', 64)->unique();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('department', 120)->nullable()->index();
            $table->string('position', 120)->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
