<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ShipmentRepository;

class TrackingApiController extends Controller
{
    public function __construct(private readonly ShipmentRepository $shipments)
    {
    }

    public function show(string $tracking_id)
    {
        $shipment = $this->shipments->findByTrackingId($tracking_id);

        if (!$shipment) {
            return response()->json(['message' => 'Shipment not found'], 404);
        }

        return response()->json([
            'tracking_id' => $shipment->tracking_id,
            'status' => $shipment->status,
            'timeline' => $shipment->trackingLogs,
        ]);
    }
}
