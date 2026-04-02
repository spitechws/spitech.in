<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'content',
        'featured_image',
        'author_name',
        'category',
        'tags',
        'view_count',
        'is_published',
        'published_at',
        'order',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_published' => 'boolean',
        'view_count' => 'integer',
        'order' => 'integer',
        'published_at' => 'datetime',
    ];

    // Auto-generate slug from title
    public static function boot()
    {
        parent::boot();
        
        static::saving(function ($post) {
            if (empty($post->slug)) {
                $post->slug = \Str::slug($post->title);
            }
        });
    }
}
