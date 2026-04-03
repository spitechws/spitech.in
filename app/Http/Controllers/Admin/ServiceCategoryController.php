<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of service categories.
     */
    public function index()
    {
        $categories = ServiceCategory::with(['parent', 'children', 'services'])
            ->orderBy('order')
            ->get();
        
        $parentCategories = ServiceCategory::where('is_parent', true)
            ->where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('admin.service-categories.index', compact('categories', 'parentCategories'));
    }

    /**
     * Show the form for creating a new service category.
     */
    public function create()
    {
        $parentCategories = ServiceCategory::where('is_parent', true)
            ->where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('admin.service-categories.create', compact('parentCategories'));
    }

    /**
     * Show the form for editing the specified service category.
     */
    public function edit(ServiceCategory $service_category)
    {
        $parentCategories = ServiceCategory::where('is_parent', true)
            ->where('status', 'active')
            ->where('id', '!=', $service_category->id) // Exclude current category
            ->orderBy('order')
            ->get();
        
        return view('admin.service-categories.edit', compact('service_category', 'parentCategories'));
    }

    /**
     * Store a newly created service category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon_class' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:service_categories,id',
            'is_parent' => 'boolean',
            'order' => 'integer|min:0',
            'show_in_menu' => 'boolean',
        ]);

        // Convert checkbox value to status
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';
        $validated['slug'] = ServiceCategory::generateSlug($validated['name']);

        ServiceCategory::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service Category created successfully!');
    }

    /**
     * Update the specified service category.
     */
    public function update(Request $request, ServiceCategory $service_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon_class' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:service_categories,id',
            'is_parent' => 'boolean',
            'order' => 'integer|min:0',
            'show_in_menu' => 'boolean',
        ]);

        // Convert checkbox value to status
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        // Update slug if name changed
        if ($validated['name'] !== $service_category->name) {
            $validated['slug'] = ServiceCategory::generateSlug($validated['name']);
        }

        $service_category->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service Category updated successfully!');
    }

    /**
     * Remove the specified service category.
     */
    public function destroy(ServiceCategory $service_category)
    {
        // Check if it's a parent category
        if ($service_category->is_parent) {
            // Get all child categories
            $children = $service_category->children;
            
            // Check if any child has services
            foreach ($children as $child) {
                if ($child->services()->count() > 0) {
                    return redirect()->route('admin.services.index')
                        ->with('error', 'Cannot delete parent category. First delete or reassign services from its child categories.');
                }
            }
            
            // Delete all child categories (will cascade automatically due to foreign key)
            foreach ($children as $child) {
                $child->delete();
            }
        } else {
            // For child categories, check if it has services
            if ($service_category->services()->count() > 0) {
                return redirect()->route('admin.services.index')
                    ->with('error', 'Cannot delete category with associated services. Please reassign or delete services first.');
            }
        }

        // Delete the category itself
        $service_category->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service Category deleted successfully!');
    }
}
