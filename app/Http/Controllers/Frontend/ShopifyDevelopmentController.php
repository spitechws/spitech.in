<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class ShopifyDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.shopify-development');
    }
}
