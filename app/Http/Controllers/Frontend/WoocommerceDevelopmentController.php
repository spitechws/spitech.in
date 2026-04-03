<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class WoocommerceDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.woocommerce-development');
    }
}
