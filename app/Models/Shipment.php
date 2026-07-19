<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'customer_id',
        'origin_hub_id',
        'destination_hub_id',
        'driver_id',
        'vehicle_id',
        'tracking_id',
        'service_type',
        'status',
        'sender_name',
        'sender_phone',
        'pickup_address',
        'receiver_name',
        'receiver_phone',
        'delivery_address',
        'weight_kg',
        'charge_amount',
        'pickup_scheduled_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'pickup_scheduled_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function originHub()
    {
        return $this->belongsTo(Hub::class, 'origin_hub_id');
    }

    public function destinationHub()
    {
        return $this->belongsTo(Hub::class, 'destination_hub_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function deliveryProof()
    {
        return $this->hasOne(DeliveryProof::class);
    }

    public function trackingLogs()
    {
        return $this->hasMany(TrackingLog::class)->latest();
    }
}
