<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['source_url', 'target_url', 'status_code', 'checked_at'])]
class BrokenLink extends Model
{
    public $timestamps = true;
}
