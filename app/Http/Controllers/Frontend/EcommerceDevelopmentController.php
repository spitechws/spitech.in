<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class EcommerceDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.ecommerce-development');
    }
}
