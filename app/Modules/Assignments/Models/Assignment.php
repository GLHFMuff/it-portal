<?php

namespace App\Modules\Assignments\Models;

use App\Models\User;
use App\Modules\Members\Models\MemberProfile;
use App\Modules\PhysicalServers\Models\PhysicalServer;
use App\Modules\VirtualMachines\Models\VirtualMachine;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'open',
        'assigned',
        'in_progress',
        'on_hold',
        'review',
        'completed',
        'cancelled',
    ];

    public const PRIORITIES = ['low', 'medium', 'high', 'critical'];

    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'created_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(MemberProfile::class, 'assignment_assignees', 'assignment_id', 'member_profile_id')
            ->withTimestamps();
    }

    public function physicalServers(): BelongsToMany
    {
        return $this->belongsToMany(PhysicalServer::class, 'assignment_physical_servers', 'assignment_id', 'physical_server_id')
            ->withTrashed()
            ->withTimestamps();
    }

    public function virtualMachines(): BelongsToMany
    {
        return $this->belongsToMany(VirtualMachine::class, 'assignment_virtual_machines', 'assignment_id', 'virtual_machine_id')
            ->withTrashed()
            ->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(AssignmentComment::class, 'assignment_id')->latest();
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AssignmentAttachment::class, 'assignment_id')->latest();
    }

    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->isPast()
            && ! in_array($this->status, ['completed', 'cancelled'], true);
    }
}
