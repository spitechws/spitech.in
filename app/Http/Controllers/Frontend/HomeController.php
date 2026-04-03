<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        // Get active services for homepage
        $services = \App\Models\Service::where('status', 'active')
            ->orderBy('order')
            ->limit(6)
            ->get();
        
        // Get active partners
        $partners = \App\Models\Partner::where('status', 'active')
            ->orderBy('order')
            ->get();
        
        // Get latest blog posts for homepage
        $blogPosts = \App\Models\BlogPost::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();
        
        // Get active testimonials
        $videoTestimonials = \App\Models\Testimonial::where('type', 'video')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
        
        $textTestimonials = \App\Models\Testimonial::where('type', 'text')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
        
        return view('frontend.home', [
            'pageTitle' => 'SpiTech Web Services - IT Solutions & Software Development Company in Bilaspur',
            'pageDescription' => 'Leading IT solution provider in Bilaspur, Chhattisgarh. Expert web development, mobile app development, digital marketing, SEO services, and enterprise software solutions.',
            'pageKeywords' => 'Spitech Web Services, IT Solutions Bilaspur, Software Development Chhattisgarh, Web Development Company, Digital Marketing Agency, SEO Services, App Development, Enterprise Software',
            'services' => $services,
            'partners' => $partners,
            'blogPosts' => $blogPosts,
            'videoTestimonials' => $videoTestimonials,
            'textTestimonials' => $textTestimonials,
        ]);
    }
}
