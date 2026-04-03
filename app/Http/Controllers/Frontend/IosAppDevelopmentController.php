<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class IosAppDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.ios-app-development');
    }
}
