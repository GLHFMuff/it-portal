<?php

namespace App\Modules\PhysicalServers\Models;

use App\Modules\VirtualMachines\Models\VirtualMachine;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhysicalServer extends Model
{
    use SoftDeletes;

    public const STATUSES = ['active', 'maintenance', 'offline', 'decommissioned'];

    protected $fillable = [
        'hostname',
        'asset_code',
        'manufacturer',
        'model',
        'serial_number',
        'processor',
        'ram',
        'storage',
        'ip_address',
        'public_ip',
        'operating_system',
        'login_username',
        'login_password',
        'location',
        'status',
        'description',
    ];

    protected $hidden = ['login_password'];

    protected function casts(): array
    {
        return [
            'login_password' => 'encrypted',
        ];
    }

    public function virtualMachines(): HasMany
    {
        return $this->hasMany(VirtualMachine::class, 'physical_server_id');
    }
}
