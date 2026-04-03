<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class ResourcesController extends Controller
{
    public function index()
    {
        return view('frontend.pages.resources');
    }
}
