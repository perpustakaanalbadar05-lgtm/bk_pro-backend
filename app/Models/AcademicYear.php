<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Traits\BelongsToTenant;

#[Fillable(['name', 'is_active', 'tenant_id'])]
class AcademicYear extends Model
{
    use SoftDeletes, BelongsToTenant;

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
