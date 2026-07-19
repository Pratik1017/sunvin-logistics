<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupRequest extends Model
{
    protected $fillable = [
        'customer_id',
        'shipment_id',
        'pickup_address',
        'requested_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return ['requested_at' => 'datetime'];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
