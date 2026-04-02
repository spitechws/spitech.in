<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class EmailMarketingController extends Controller
{
    public function index()
    {
        return view('frontend.pages.email-marketing');
    }
}
