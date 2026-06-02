<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Traits\BelongsToTenant;

#[Fillable([
    'tenant_id', 'student_id', 'case_number', 'date', 'reporter',
    'category', 'description', 'points', 'status', 'photo_path'
])]
class Violation extends Model
{
    use SoftDeletes, BelongsToTenant;

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
