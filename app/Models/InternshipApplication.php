<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'whatsapp',
        'qualification',
        'college',
        'graduation_year',
        'skills',
        'domain',
        'duration',
        'mode',
        'start_date',
        'why_internship',
        'projects',
        'resume_path',
        'status',
        'admin_notes',
    ];
}
