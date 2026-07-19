<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hub extends Model
{
    protected $fillable = [
        'name',
        'city_code',
        'city',
        'state',
        'address',
        'contact_number',
    ];
}
