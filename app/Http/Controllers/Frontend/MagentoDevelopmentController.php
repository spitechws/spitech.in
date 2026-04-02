<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class MagentoDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.magento-development');
    }
}
