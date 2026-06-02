<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Traits\BelongsToTenant;

#[Fillable([
    'tenant_id', 'school_class_id', 'nis', 'nisn', 'name', 'gender',
    'address', 'father_name', 'mother_name', 'parent_phone', 
    'parent_job', 'entrance_year'
])]
class Student extends Model
{
    use SoftDeletes, BelongsToTenant;

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    public function counselings()
    {
        return $this->hasMany(Counseling::class);
    }
}
