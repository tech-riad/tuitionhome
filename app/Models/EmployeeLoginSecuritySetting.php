<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeLoginSecuritySetting extends Model
{
    protected $fillable = [
        'user_agent_enabled',
        'ip_enabled',
    ];

    protected $casts = [
        'user_agent_enabled' => 'boolean',
        'ip_enabled' => 'boolean',
    ];
}
