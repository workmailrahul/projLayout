<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = ['name', 'guard_name'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->guard_name = 'web';
        });
        static::updating(function ($model) {
            $model->guard_name = 'web';
        });
    }
}
