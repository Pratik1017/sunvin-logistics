<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    protected $fillable = [
        'full_name',
        'phone_number',
        'email',
        'address',
        'city',
        'aadhar_number',
        'driving_license_number',
        'vehicle_type',
        'vehicle_number',
        'joining_date',
        'assigned_hub',
        'assigned_area',
        'status',
        'profile_photo_path',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'verified_at' => 'datetime',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
