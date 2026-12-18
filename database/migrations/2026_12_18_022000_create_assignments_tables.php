<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('priority', 32)->default('medium')->index();
            $table->string('status', 32)->default('open')->index();
            $table->date('due_date')->nullable()->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_assignees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('member_profile_id')->constrained('member_profiles')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['assignment_id', 'member_profile_id'], 'uq_assignment_member');
        });

        Schema::create('assignment_physical_servers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('physical_server_id')->constrained('physical_servers')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['assignment_id', 'physical_server_id'], 'uq_assignment_server');
        });

        Schema::create('assignment_virtual_machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('virtual_machine_id')->constrained('virtual_machines')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['assignment_id', 'virtual_machine_id'], 'uq_assignment_vm');
        });

        Schema::create('assignment_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->string('original_name');
            $table->string('stored_name')->unique();
            $table->string('disk', 32)->default('local');
            $table->string('storage_path');
            $table->string('mime_type', 128);
            $table->string('extension', 16);
            $table->unsignedBigInteger('size_bytes');
            $table->string('checksum_sha256', 64);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_attachments');
        Schema::dropIfExists('assignment_comments');
        Schema::dropIfExists('assignment_virtual_machines');
        Schema::dropIfExists('assignment_physical_servers');
        Schema::dropIfExists('assignment_assignees');
        Schema::dropIfExists('assignments');
    }
};
