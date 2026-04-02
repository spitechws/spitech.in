<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class PpcAdvertisingController extends Controller
{
    public function index()
    {
        return view('frontend.pages.ppc-advertising');
    }
}
