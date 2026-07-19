<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'hub_id',
        'name',
        'code',
        'capacity',
        'current_load',
    ];

    public function hub()
    {
        return $this->belongsTo(Hub::class);
    }
}
