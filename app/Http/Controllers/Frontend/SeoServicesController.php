<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class SeoServicesController extends Controller
{
    public function index()
    {
        return view('frontend.pages.seo-services');
    }
}
