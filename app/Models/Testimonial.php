<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'designation',
        'description',
        'video_url',
        'video_id',
        'thumbnail',
        'use_default_thumbnail',
        'image',
        'rating',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'use_default_thumbnail' => 'boolean',
        'rating' => 'integer',
        'order' => 'integer',
    ];

    /**
     * Extract YouTube video ID from URL
     */
    public static function extractYouTubeId($url)
    {
        if (!$url) {
            return null;
        }

        // Handle both full and short URLs
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/';
        preg_match($pattern, $url, $matches);
        
        return $matches[1] ?? null;
    }

    /**
     * Get YouTube thumbnail URL
     */
    public function getYouTubeThumbnailAttribute()
    {
        if ($this->video_id) {
            return "https://img.youtube.com/vi/{$this->video_id}/maxresdefault.jpg";
        }
        return null;
    }

    /**
     * Scope for active testimonials
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered testimonials
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
