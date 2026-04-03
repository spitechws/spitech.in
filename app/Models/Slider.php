<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'image',
        'video',
        'youtube_url',
        'title',
        'subtitle',
        'cta_button_text',
        'cta_button_link',
        'status',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];
}
