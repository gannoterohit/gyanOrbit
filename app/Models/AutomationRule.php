<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'trigger_event', 'action_type', 'is_active', 'last_run_at', 'run_count', 'config'])]
class AutomationRule extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_run_at' => 'datetime',
            'config' => 'array',
        ];
    }
}
