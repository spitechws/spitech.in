<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class MobileAppDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.mobile-app-development');
    }
}
