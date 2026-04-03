<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'full_name',
        'email',
        'phone',
        'linkedin',
        'portfolio_url',
        'cover_letter',
        'custom_fields',
        'resume_path',
        'resume_filename',
        'resume_size',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'resume_size' => 'integer',
    ];

    // Relationships
    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
