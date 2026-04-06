<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareersController extends Controller
{
    public function index()
    {
        // Get active jobs count for overview
        $activeJobs = Job::active()->count();
        $departments = Job::active()->distinct()->pluck('department');
        
        return view('frontend.pages.careers', compact('activeJobs', 'departments'));
    }
    
    /**
     * Display Our Team page
     */
    public function ourTeam()
    {
        return view('frontend.pages.our-team');
    }
    
    /**
     * Display CSR Activities page
     */
    public function csrActivities()
    {
        return view('frontend.pages.csr-activities');
    }
    
    /**
     * Display Diversity & Inclusion page
     */
    public function diversityInclusion()
    {
        return view('frontend.pages.diversity-inclusion');
    }
    
    /**
     * Display Life at SpiTech page
     */
    public function lifeAtSpitech()
    {
        return view('frontend.pages.life-at-spitech');
    }
    
    /**
     * Display Team Events page
     */
    public function teamEvents()
    {
        return view('frontend.pages.team-events');
    }
    
    /**
     * Display Work Environment page
     */
    public function workEnvironment()
    {
        return view('frontend.pages.work-environment');
    }
    
    /**
     * Display Our Culture page
     */
    public function ourCulture()
    {
        return view('frontend.pages.our-culture');
    }
    
    /**
     * Display Internship Programs page
     */
    public function internshipPrograms()
    {
        return view('frontend.pages.internship-programs');
    }
    
    /**
     * Display Current Openings page
     */
    public function currentOpenings(Request $request)
    {
        $query = Job::active()->latest();
        
        // Apply filters
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }
        
        $jobs = $query->get();
        
        // Get unique values for filters
        $departments = Job::active()->distinct()->pluck('department')->filter();
        $locations = Job::active()->distinct()->pluck('location')->filter();
        $jobTypes = collect(['Full-time', 'Part-time', 'Contract', 'Internship']);
        
        return view('frontend.pages.current-openings', compact('jobs', 'departments', 'locations', 'jobTypes'));
    }
    
    /**
     * Display Submit Resume page
     */
    public function submitResume()
    {
        return view('frontend.pages.submit-resume');
    }
    
    /**
     * Display Learning & Development page
     */
    public function learningDevelopment()
    {
        return view('frontend.pages.learning-development');
    }
    
    /**
     * Submit internship application
     */
    public function submitInternshipApplication(Request $request)
    {
        $validator = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'whatsapp' => 'nullable|string|max:15',
            'qualification' => 'required|string|max:255',
            'college' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|integer|min:2020|max:2026',
            'skills' => 'nullable|string',
            'domain' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'mode' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'why_internship' => 'required|string',
            'projects' => 'nullable|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'terms' => 'accepted',
        ]);

        // Upload resume
        $resumePath = $request->file('resume')->store('internships/resumes', 'public');

        // Create internship application
        InternshipApplication::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'whatsapp' => $request->whatsapp,
            'qualification' => $request->qualification,
            'college' => $request->college,
            'graduation_year' => $request->graduation_year,
            'skills' => $request->skills,
            'domain' => $request->domain,
            'duration' => $request->duration,
            'mode' => $request->mode,
            'start_date' => $request->start_date,
            'why_internship' => $request->why_internship,
            'projects' => $request->projects,
            'resume_path' => $resumePath,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your application has been submitted successfully! We will review it and get back to you within 48 hours.',
        ]);
    }
}
