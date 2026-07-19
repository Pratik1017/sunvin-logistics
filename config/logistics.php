<?php

return [
    'roles' => [
        'super_admin',
        'operations_manager',
        'hub_manager',
        'driver',
        'customer',
    ],
    'shipment_status_flow' => [
        'booked',
        'pickup_scheduled',
        'picked_up',
        'at_origin_hub',
        'in_transit',
        'at_regional_hub',
        'at_destination_hub',
        'out_for_delivery',
        'delivered',
    ],
    'city_codes' => ['PNQ', 'MUM', 'BLR', 'DEL', 'HYD', 'CHE'],
];
