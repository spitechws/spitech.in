<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class DigitalMarketingController extends Controller
{
    public function index()
    {
        return view('frontend.pages.digital-marketing');
    }
}
