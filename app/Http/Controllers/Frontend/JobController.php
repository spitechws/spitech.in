<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JobController extends Controller
{
    /**
     * Display current job openings
     */
    public function currentOpenings()
    {
        $jobs = Job::active()
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get unique departments and locations for filters
        $departments = Job::active()->distinct()->pluck('department');
        $locations = Job::active()->distinct()->pluck('location');
        $jobTypes = Job::active()->distinct()->pluck('job_type');
        $experienceLevels = Job::active()->distinct()->pluck('experience_level');

        return view('frontend.pages.current-openings', compact(
            'jobs',
            'departments',
            'locations',
            'jobTypes',
            'experienceLevels'
        ));
    }

    /**
     * Display single job details
     */
    public function jobDetails($slug)
    {
        $job = Job::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.pages.job-details', compact('job'));
    }

    /**
     * Show application form for a specific job
     */
    public function applyForm($jobId)
    {
        $job = Job::where('id', $jobId)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.pages.apply-job', compact('job'));
    }

    /**
     * Submit job application
     */
    public function submitApplication(Request $request, $jobId)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'linkedin' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'cover_letter' => 'required|string',
            'resume' => 'required|file|mimes:pdf|max:2048', // Max 2MB
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $job = Job::findOrFail($jobId);

        // Handle resume upload
        $resumePath = null;
        $resumeFilename = null;
        $resumeSize = null;

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            
            // Check file size (2MB max)
            if ($file->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()
                    ->withErrors(['resume' => 'Resume size should not exceed 2MB'])
                    ->withInput();
            }

            $resumeFilename = time() . '_' . Str::random(10) . '_' . $file->getClientOriginalName();
            $resumePath = $file->storeAs('job_applications/resumes', $resumeFilename, 'public');
            $resumeSize = round($file->getSize() / 1024, 2); // Size in KB
        }

        // Collect custom fields data
        $customFields = [];
        foreach ($request->except([
            '_token', '_method', 'full_name', 'email', 'phone', 
            'linkedin', 'portfolio_url', 'cover_letter', 'resume'
        ]) as $key => $value) {
            if (!Str::startsWith($key, '_')) {
                $customFields[$key] = $value;
            }
        }

        // Create application
        JobApplication::create([
            'job_id' => $job->id,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'linkedin' => $request->linkedin,
            'portfolio_url' => $request->portfolio_url,
            'cover_letter' => $request->cover_letter,
            'custom_fields' => $customFields,
            'resume_path' => $resumePath,
            'resume_filename' => $resumeFilename,
            'resume_size' => $resumeSize,
            'status' => 'pending',
        ]);

        return redirect()->route('current-openings')
            ->with('success', 'Your application has been submitted successfully! We will review it soon.');
    }
}
