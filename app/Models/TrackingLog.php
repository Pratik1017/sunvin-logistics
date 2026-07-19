<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingLog extends Model
{
    protected $fillable = [
        'shipment_id',
        'status',
        'remarks',
        'location',
        'updated_by',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
