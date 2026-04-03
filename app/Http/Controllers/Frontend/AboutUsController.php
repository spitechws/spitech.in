<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class AboutUsController extends Controller
{
    public function index()
    {
        return view('frontend.pages.about-us', [
            'pageTitle' => 'About Us - SpiTech Web Services',
            'pageDescription' => 'Learn about SpiTech Web Services, our mission, vision, and commitment to delivering excellence.',
            'pageKeywords' => 'About SpiTech, IT Company Bilaspur, Software Company Chhattisgarh'
        ]);
    }
}
