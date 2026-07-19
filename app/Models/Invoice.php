<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id',
        'shipment_id',
        'invoice_number',
        'invoice_type',
        'taxable_amount',
        'gst_percent',
        'gst_amount',
        'total_amount',
        'invoice_date',
        'due_date',
        'payment_terms',
        'place_of_supply',
        'billing_address',
        'consignee_name',
        'consignee_address',
        'sac_code',
        'freight_amount',
        'fuel_surcharge',
        'handling_charges',
        'insurance_charges',
        'discount_amount',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'due_date' => 'date',
        ];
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
