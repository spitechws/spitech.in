<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceEnquiry;
use Illuminate\Http\Request;

class ServiceEnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enquiries = ServiceEnquiry::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.service-enquiry.index', compact('enquiries'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceEnquiry $serviceEnquiry)
    {
        // Mark as read
        $serviceEnquiry->update(['is_read' => true]);
        return view('admin.service-enquiry.show', compact('serviceEnquiry'));
    }

    /**
     * Mark enquiry as read.
     */
    public function markAsRead(ServiceEnquiry $enquiry)
    {
        $enquiry->update(['is_read' => true]);
        return redirect()->back()->with('success', 'Enquiry marked as read!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceEnquiry $serviceEnquiry)
    {
        $serviceEnquiry->delete();
        return redirect()->route('admin.service-enquiry.index')
            ->with('success', 'Enquiry deleted successfully!');
    }
}
