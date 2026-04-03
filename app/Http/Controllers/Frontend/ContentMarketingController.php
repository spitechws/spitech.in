<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class ContentMarketingController extends Controller
{
    public function index()
    {
        return view('frontend.pages.content-marketing');
    }
}
