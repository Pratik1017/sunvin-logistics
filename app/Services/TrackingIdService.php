<?php

namespace App\Services;

use App\Models\Shipment;

class TrackingIdService
{
    public function generate(string $cityCode): string
    {
        $cityCode = strtoupper($cityCode);
        $count = Shipment::where('tracking_id', 'like', "AGC-{$cityCode}-%")->count() + 1;

        return sprintf('AGC-%s-%06d', $cityCode, $count);
    }
}
