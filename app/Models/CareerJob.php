<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerJob extends Model
{
    protected $fillable = [
        'title',
        'department',
        'location',
        'employment_type',
        'experience_level',
        'openings',
        'salary_range',
        'description',
        'requirements',
        'perks',
        'is_active',
        'posted_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function applications()
    {
        return $this->hasMany(CareerApplication::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
