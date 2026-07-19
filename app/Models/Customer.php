<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'gst_number',
        'address',
        'billing_type',
        'credit_limit',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function pickupRequests()
    {
        return $this->hasMany(PickupRequest::class);
    }
}
