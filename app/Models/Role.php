<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Support\Str;

class Role extends SpatieRole
{
    protected $fillable = ['name', 'guard_name', 'slug'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->guard_name = 'web';
            $model->slug = Str::slug($model->name, '_');
        });
        static::updating(function ($model) {
            $model->guard_name = 'web';
            $model->slug = Str::slug($model->name, '_');
        });
    }
}
