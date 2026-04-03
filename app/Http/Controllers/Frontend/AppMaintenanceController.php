<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class AppMaintenanceController extends Controller
{
    public function index()
    {
        return view('frontend.pages.app-maintenance');
    }
}
