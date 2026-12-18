<?php

namespace App\Modules\Members\Models;

use App\Models\User;
use App\Modules\Assignments\Models\Assignment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberProfile extends Model
{
    use SoftDeletes;

    public const STATUSES = ['active', 'inactive', 'on_leave'];

    protected $fillable = [
        'user_id',
        'employee_id',
        'full_name',
        'email',
        'department',
        'position',
        'phone',
        'profile_picture',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignments(): BelongsToMany
    {
        return $this->belongsToMany(Assignment::class, 'assignment_assignees', 'member_profile_id', 'assignment_id')
            ->withTimestamps();
    }
}
