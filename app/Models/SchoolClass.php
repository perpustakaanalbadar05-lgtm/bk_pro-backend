<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Traits\BelongsToTenant;

#[Fillable(['name', 'level', 'major', 'homeroom_teacher_name', 'tenant_id'])]
class SchoolClass extends Model
{
    use SoftDeletes, BelongsToTenant;
}
