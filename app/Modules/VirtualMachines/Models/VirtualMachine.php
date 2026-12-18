<?php

namespace App\Modules\VirtualMachines\Models;

use App\Modules\PhysicalServers\Models\PhysicalServer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VirtualMachine extends Model
{
    use SoftDeletes;

    public const STATUSES = ['running', 'stopped', 'maintenance', 'decommissioned'];

    protected $fillable = [
        'physical_server_id',
        'vm_name',
        'hypervisor',
        'ip_address',
        'public_ip',
        'operating_system',
        'login_username',
        'login_password',
        'vm_directory',
        'cpu_cores',
        'ram',
        'storage',
        'purpose',
        'status',
        'description',
    ];

    protected $hidden = ['login_password'];

    protected function casts(): array
    {
        return [
            'cpu_cores' => 'integer',
            'login_password' => 'encrypted',
        ];
    }

    public function physicalServer(): BelongsTo
    {
        return $this->belongsTo(PhysicalServer::class, 'physical_server_id');
    }
}
