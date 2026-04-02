<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class CrossPlatformAppsController extends Controller
{
    public function index()
    {
        return view('frontend.pages.cross-platform-apps');
    }
}
