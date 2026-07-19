<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'career_job_id',
        'full_name',
        'email',
        'phone',
        'city',
        'experience_years',
        'current_company',
        'resume_link',
        'resume_path',
        'cover_letter',
        'status',
        'admin_reply',
        'replied_at',
        'replied_by',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function job()
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }
}
