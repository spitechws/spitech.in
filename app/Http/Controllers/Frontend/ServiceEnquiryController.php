<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ServiceEnquiry;
use Illuminate\Http\Request;

class ServiceEnquiryController extends Controller
{
    /**
     * Store a newly created service enquiry in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'service_name' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        ServiceEnquiry::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your enquiry has been submitted successfully. We will contact you soon.'
        ]);
    }
}
