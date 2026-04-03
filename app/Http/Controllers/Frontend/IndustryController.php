<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;

class IndustryController extends Controller
{
    /**
     * Display industry details page.
     */
    public function show($slug)
    {
        $industry = Industry::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        // Get related industries for sidebar
        $relatedIndustries = Industry::where('id', '!=', $industry->id)
            ->where('is_active', true)
            ->limit(5)
            ->get();
        
        return view('frontend.pages.industry-details', compact('industry', 'relatedIndustries'));
    }
}
