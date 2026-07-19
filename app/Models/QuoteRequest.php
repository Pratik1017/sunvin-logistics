<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'origin_city',
        'destination_city',
        'weight_kg',
        'service_type',
        'notes',
        'status',
    ];
}
