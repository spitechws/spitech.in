<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'image', 'icon', 'short_description', 'description', 'features',
        'whatsapp_number', 'meta_keywords', 'meta_description', 'status', 'order', 'category_id',
    ];

    protected $casts = [
        'order' => 'integer',
        'features' => 'array', // Store features as JSON array
    ];

    // Service belongs to a category
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public static function generateSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        return $slug;
    }
}
