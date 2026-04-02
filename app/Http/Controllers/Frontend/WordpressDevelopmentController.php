<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class WordpressDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.wordpress-development');
    }
}
