<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'slug'];

    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class);
    }
}
