<?php

namespace App\Repositories;

use App\Models\Shipment;

class ShipmentRepository
{
    public function paginate(int $perPage = 15)
    {
        return Shipment::with(['customer.user', 'trackingLogs'])->latest()->paginate($perPage);
    }

    public function findByTrackingId(string $trackingId): ?Shipment
    {
        return Shipment::with(['customer.user', 'trackingLogs'])->where('tracking_id', $trackingId)->first();
    }
}
