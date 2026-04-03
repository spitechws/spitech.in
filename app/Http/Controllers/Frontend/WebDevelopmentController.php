<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class WebDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.web-development');
    }
}
