<?php

namespace App\Modules\SystemSettings\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'updated_by',
    ];
}
