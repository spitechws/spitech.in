<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        // Get active services for sidebar
        $services = Service::where('status', 'active')
            ->orderBy('order')
            ->limit(5)
            ->get();
        
        // Get published blog posts with pagination and search
        $query = BlogPost::where('is_published', true)
            ->orderBy('published_at', 'desc');
        
        // Handle search functionality
        if (request()->has('search')) {
            $searchTerm = request('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('content', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('short_description', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        $posts = $query->paginate(6);
        
        return view('frontend.pages.blog', compact('services', 'posts'));
    }

    /**
     * Display blog details page
     */
    public function show($slug)
    {
        // Get blog post by slug
        $post = BlogPost::where('slug', $slug)->firstOrFail();
        
        // Get active services for sidebar
        $services = Service::where('status', 'active')
            ->orderBy('order')
            ->limit(5)
            ->get();
        
        return view('frontend.pages.blog-details', compact('post', 'services'));
    }
}
