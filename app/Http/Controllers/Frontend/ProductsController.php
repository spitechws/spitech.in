<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductsController extends Controller
{
    /**
     * Display products listing page.
     */
    public function index()
    {
        $categorySlug = request('category');
        
        if ($categorySlug) {
            $category = ProductCategory::where('slug', $categorySlug)->firstOrFail();
            $products = Product::where('status', 'active')
                ->where('category_id', $category->id)
                ->orderBy('order')
                ->get();
        } else {
            $category = null;
            $products = Product::where('status', 'active')->orderBy('order')->get();
        }
        
        $categories = ProductCategory::getHierarchicalStructure();
        
        return view('frontend.pages.products', compact('products', 'categories', 'category'));
    }

    /**
     * Display product details page.
     */
    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        
        // Get all active products for sidebar
        $allProducts = Product::where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('frontend.pages.product-details', compact('product', 'allProducts'));
    }
}
