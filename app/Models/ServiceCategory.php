<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon_class',
        'parent_id',
        'is_parent',
        'order',
        'show_in_menu',
        'status',
    ];

    protected $casts = [
        'is_parent' => 'boolean',
        'show_in_menu' => 'boolean',
        'order' => 'integer',
    ];

    public static function generateSlug($name, $parentId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (self::where('slug', $slug)
            ->when($parentId, fn($q) => $q->where('parent_id', $parentId))
            ->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    // Parent category can have many child categories
    public function children()
    {
        return $this->hasMany(ServiceCategory::class, 'parent_id');
    }

    // Child category belongs to a parent
    public function parent()
    {
        return $this->belongsTo(ServiceCategory::class, 'parent_id');
    }

    // Category has many services
    public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }

    // Get all parent categories with their children for hierarchical menu
    public static function getHierarchicalStructure()
    {
        return self::whereNull('parent_id')
            ->where('is_parent', true)
            ->where('status', 'active')
            ->with(['children' => function ($query) {
                $query->where('status', 'active')
                    ->orderBy('order');
            }])
            ->orderBy('order')
            ->get();
    }

    // Keep backward compatibility
    public static function getMegamenuStructure()
    {
        return self::getHierarchicalStructure();
    }
}
