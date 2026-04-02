<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Industry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'solutions',
        'icon_class',
        'order',
        'is_active',
    ];

    protected $casts = [
        'solutions' => 'array',
        'is_active' => 'boolean',
    ];

    // Auto-generate slug if not provided
    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($industry) {
            if (empty($industry->slug)) {
                $industry->slug = Str::slug($industry->name);
            }
        });
    }
}
