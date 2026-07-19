<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LorryReceipt extends Model
{
    protected $fillable = [
        'lr_number',
        'lr_date',
        'status',
        'customer_ref_no',
        'issuing_branch',
        'booked_at_risk',
        'consignor_name',
        'consignor_address',
        'consignor_phone',
        'consignor_gst',
        'consignee_name',
        'consignee_address',
        'consignee_phone',
        'consignee_gst',
        'origin',
        'destination',
        'vehicle_number',
        'vehicle_type',
        'driver_name',
        'driver_phone',
        'expected_collection_date',
        'expected_delivery_date',
        'vehicle_in_origin',
        'vehicle_out_origin',
        'vehicle_in_destination',
        'vehicle_out_destination',
        'no_of_packages',
        'package_type',
        'length_cm',
        'width_cm',
        'height_cm',
        'volume_cbm',
        'description_of_goods',
        'actual_weight_kg',
        'charged_weight_kg',
        'invoice_number',
        'invoice_value',
        'freight_charges',
        'surcharges',
        'gst_percent',
        'gst_amount',
        'total_amount',
        'payment_mode',
        'delivery_type',
        'shipment_type',
        'gst_payable_by',
        'billing_type',
        'movement_type',
        'service_type',
        'e_way_bill_no',
        'e_way_bill_date',
        'e_way_bill_expiry',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'lr_date' => 'date',
            'e_way_bill_date' => 'date',
            'e_way_bill_expiry' => 'date',
            'expected_collection_date' => 'datetime',
            'expected_delivery_date' => 'datetime',
            'vehicle_in_origin' => 'datetime',
            'vehicle_out_origin' => 'datetime',
            'vehicle_in_destination' => 'datetime',
            'vehicle_out_destination' => 'datetime',
            'actual_weight_kg' => 'decimal:2',
            'charged_weight_kg' => 'decimal:2',
            'invoice_value' => 'decimal:2',
            'freight_charges' => 'decimal:2',
            'surcharges' => 'decimal:2',
            'gst_percent' => 'decimal:2',
            'gst_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'length_cm' => 'decimal:2',
            'width_cm' => 'decimal:2',
            'height_cm' => 'decimal:2',
            'volume_cbm' => 'decimal:4',
        ];
    }

    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Generate the next auto-incrementing LR number.
     */
    public static function generateLrNumber(): string
    {
        $last = static::orderByDesc('id')->value('lr_number');

        if ($last && preg_match('/AGC-LR-(\d+)$/', $last, $m)) {
            $next = (int) $m[1] + 1;
        } else {
            $next = 1;
        }

        return 'AGC-LR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
