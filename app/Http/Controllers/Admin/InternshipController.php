<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class InternshipController extends Controller
{
    /**
     * Display a listing of internship applications.
     */
    public function index()
    {
        $applications = InternshipApplication::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.internships.index', compact('applications'));
    }

    /**
     * Display the specified internship application.
     */
    public function show($id)
    {
        $application = InternshipApplication::findOrFail($id);
        return view('admin.internships.show', compact('application'));
    }

    /**
     * Update the status of an internship application.
     */
    public function updateStatus(Request $request, $id)
    {
        $application = InternshipApplication::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,shortlisted,rejected,hired',
            'admin_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->route('admin.internships.show', $id)
            ->with('success', 'Application status updated successfully!');
    }

    /**
     * Download resume file.
     */
    public function downloadResume($id)
    {
        $application = InternshipApplication::findOrFail($id);
        
        if (Storage::exists($application->resume_path)) {
            return Storage::download($application->resume_path);
        }

        return redirect()->back()->with('error', 'Resume file not found.');
    }

    /**
     * Get statistics for dashboard.
     */
    public function stats()
    {
        $total = InternshipApplication::count();
        $pending = InternshipApplication::where('status', 'pending')->count();
        $reviewed = InternshipApplication::where('status', 'reviewed')->count();
        $shortlisted = InternshipApplication::where('status', 'shortlisted')->count();
        $hired = InternshipApplication::where('status', 'hired')->count();

        return response()->json([
            'total' => $total,
            'pending' => $pending,
            'reviewed' => $reviewed,
            'shortlisted' => $shortlisted,
            'hired' => $hired,
        ]);
    }
}
