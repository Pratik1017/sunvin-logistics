<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'driver_id',
        'registration_number',
        'type',
        'model',
        'capacity_kg',
        'status',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
