<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'user_id',
        'employee_code',
        'license_number',
        'license_expiry',
        'vehicle_type',
        'rating',
    ];

    protected function casts(): array
    {
        return [
            'license_expiry' => 'date',
            'rating' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
