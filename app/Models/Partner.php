<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'logo', 'short_description', 'description', 'portal_url', 'status', 'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];
}
