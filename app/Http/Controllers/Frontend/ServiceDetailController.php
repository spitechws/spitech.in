<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceDetailController extends Controller
{
    public function index()
    {
        return view('frontend.pages.service-detail');
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        
        return view('frontend.pages.service-detail', compact('service'));
    }
}
