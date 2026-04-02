<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class LaravelDevelopmentController extends Controller
{
    public function index()
    {
        return view('frontend.pages.laravel-development');
    }
}
