<?php

namespace App\Traits;

use App\Models\Scopes\TenantScope;
use App\Models\School;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->tenant_id) {
                $model->tenant_id = Auth::user()->tenant_id;
            }
        });
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'tenant_id');
    }
}
