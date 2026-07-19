<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Hub;
use App\Models\Shipment;
use Illuminate\Support\Facades\Cache;

class PerformanceCache
{
    public const CACHE_TTL = 3600; // 1 hour

    public static function warmupCache(): void
    {
        // Cache hub list
        Cache::remember('hubs:all', self::CACHE_TTL, function () {
            return Hub::orderBy('city')->get();
        });

        // Cache driver status options
        Cache::remember('drivers:status_options', self::CACHE_TTL, function () {
            return ['active', 'inactive', 'suspended'];
        });

        // Cache shipment status options
        Cache::remember('shipments:status_options', self::CACHE_TTL, function () {
            return [
                'booked' => 'Booked',
                'picked_up' => 'Picked Up',
                'in_transit' => 'In Transit',
                'at_destination_hub' => 'At Destination Hub',
                'out_for_delivery' => 'Out For Delivery',
                'delivery_exception' => 'Delivery Exception',
                'delivered' => 'Delivered',
                'cancelled' => 'Cancelled',
            ];
        });
    }

    public static function getHubs()
    {
        return Cache::remember('hubs:all', self::CACHE_TTL, function () {
            return Hub::orderBy('city')->get();
        });
    }

    public static function clearAllCaches(): void
    {
        Cache::forget('hubs:all');
        Cache::forget('drivers:status_options');
        Cache::forget('shipments:status_options');
    }
}
