<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    /**
     * Display a listing of jobs.
     */
    public function index()
    {
        $jobs = Job::orderBy('order')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new job.
     */
    public function create()
    {
        return view('admin.jobs.create');
    }

    /**
     * Store a newly created job in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:jobs,title',
            'job_type' => 'required|in:Full-time,Part-time,Remote,Internship,Contract',
            'location' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'experience_level' => 'required|in:Fresher,Junior,Mid-Level,Senior',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
            'description' => 'required|string',
            'responsibilities' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'vacancies' => 'required|integer|min:1',
            'deadline' => 'required|date|after:today',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $job = Job::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'job_type' => $request->job_type,
            'location' => $request->location,
            'department' => $request->department,
            'experience_level' => $request->experience_level,
            'min_salary' => $request->min_salary,
            'max_salary' => $request->max_salary,
            'description' => $request->description,
            'responsibilities' => $request->responsibilities,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'vacancies' => $request->vacancies,
            'deadline' => $request->deadline,
            'is_active' => $request->has('is_active'),
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job created successfully!');
    }

    /**
     * Display the specified job.
     */
    public function show(string $id)
    {
        $job = Job::with('applications')->findOrFail($id);
        return view('admin.jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified job.
     */
    public function edit(string $id)
    {
        $job = Job::findOrFail($id);
        return view('admin.jobs.edit', compact('job'));
    }

    /**
     * Update the specified job in storage.
     */
    public function update(Request $request, string $id)
    {
        $job = Job::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:jobs,title,' . $job->id,
            'job_type' => 'required|in:Full-time,Part-time,Remote,Internship,Contract',
            'location' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'experience_level' => 'required|in:Fresher,Junior,Mid-Level,Senior',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
            'description' => 'required|string',
            'responsibilities' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'vacancies' => 'required|integer|min:1',
            'deadline' => 'required|date|after:today',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $job->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'job_type' => $request->job_type,
            'location' => $request->location,
            'department' => $request->department,
            'experience_level' => $request->experience_level,
            'min_salary' => $request->min_salary,
            'max_salary' => $request->max_salary,
            'description' => $request->description,
            'responsibilities' => $request->responsibilities,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'vacancies' => $request->vacancies,
            'deadline' => $request->deadline,
            'is_active' => $request->has('is_active'),
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job updated successfully!');
    }

    /**
     * Remove the specified job from storage.
     */
    public function destroy(string $id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job deleted successfully!');
    }

    /**
     * Display all job applications.
     */
    public function applications()
    {
        $applications = JobApplication::with('job')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('admin.jobs.applications', compact('applications'));
    }

    /**
     * View single application details.
     */
    public function viewApplication($id)
    {
        $application = JobApplication::with('job')->findOrFail($id);
        return view('admin.jobs.view-application', compact('application'));
    }

    /**
     * Update application status.
     */
    public function updateApplicationStatus(Request $request, $id)
    {
        $application = JobApplication::findOrFail($id);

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

        return redirect()->route('admin.jobs.applications.view', $id)
            ->with('success', 'Application status updated successfully!');
    }
}
