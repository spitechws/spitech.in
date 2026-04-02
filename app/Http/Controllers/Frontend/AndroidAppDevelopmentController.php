<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class AndroidAppDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.android-app-development');
    }
}
