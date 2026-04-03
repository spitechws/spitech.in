<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServicesController extends Controller
{
    /**
     * Display services listing page.
     */
    public function index()
    {
        $services = Service::where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('frontend.pages.services', compact('services'));
    }

    /**
     * Display service details page.
     */
    public function show($slug)
    {
        $service = Service::with('category')->where('slug', $slug)->firstOrFail();
        
        // Get all active services for sidebar
        $allServices = Service::where('status', 'active')
            ->orderBy('order')
            ->get();
        
        return view('frontend.pages.service-details', compact('service', 'allServices'));
    }
}
