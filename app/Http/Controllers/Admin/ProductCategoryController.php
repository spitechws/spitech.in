<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of product categories.
     */
    public function index()
    {
        $categories = ProductCategory::with(['parent', 'children', 'products'])
            ->orderBy('order')
            ->get();
        
        $parentCategories = ProductCategory::where('is_parent', true)
            ->where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('admin.product-categories.index', compact('categories', 'parentCategories'));
    }

    /**
     * Show the form for creating a new product category.
     */
    public function create()
    {
        $parentCategories = ProductCategory::where('is_parent', true)
            ->where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('admin.product-categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created product category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:product_categories',
            'description' => 'nullable|string',
            'icon_class' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:product_categories,id',
            'is_parent' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'show_in_menu' => 'boolean',
            'status' => 'required|in:active,inactive',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = ProductCategory::generateSlug(
                $validated['name'], 
                $validated['parent_id'] ?? null
            );
        }

        ProductCategory::create($validated);

        return redirect()->route('admin.products.index', ['tab' => 'categories'])
            ->with('success', 'Product category created successfully.');
    }

    /**
     * Show the form for editing the specified product category.
     */
    public function edit(ProductCategory $product_category)
    {
        $parentCategories = ProductCategory::where('is_parent', true)
            ->where('status', 'active')
            ->where('id', '!=', $product_category->id)
            ->orderBy('order')
            ->get();
        
        return view('admin.product-categories.edit', compact('product_category', 'parentCategories'));
    }

    /**
     * Update the specified product category in storage.
     */
    public function update(Request $request, ProductCategory $product_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:product_categories,slug,' . $product_category->id,
            'description' => 'nullable|string',
            'icon_class' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:product_categories,id',
            'is_parent' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'show_in_menu' => 'boolean',
            'status' => 'required|in:active,inactive',
        ]);

        // Generate slug if not provided and changed
        if (empty($validated['slug']) || $validated['slug'] !== $product_category->slug) {
            $validated['slug'] = ProductCategory::generateSlug(
                $validated['name'], 
                $validated['parent_id'] ?? null
            );
        }

        $product_category->update($validated);

        return redirect()->route('admin.products.index', ['tab' => 'categories'])
            ->with('success', 'Product category updated successfully.');
    }

    /**
     * Remove the specified product category from storage.
     */
    public function destroy(ProductCategory $product_category)
    {
        $product_category->delete();

        return redirect()->route('admin.products.index', ['tab' => 'categories'])
            ->with('success', 'Product category deleted successfully.');
    }
}
