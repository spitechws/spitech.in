@extends('admin.layouts.app')

@section('title', 'Application Details - ' . $application->full_name)

@section('content')
<div class="pagetitle">
  <h1>Application Details</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.jobs.index') }}">Jobs</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.jobs.applications') }}">Applications</a></li>
      <li class="breadcrumb-item active">{{ $application->full_name }}</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <!-- Candidate Information -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Candidate Information</h5>
          <span class="badge 
            @if($application->status == 'pending') bg-warning
            @elseif($application->status == 'reviewed') bg-info
            @elseif($application->status == 'shortlisted') bg-success
            @elseif($application->status == 'rejected') bg-danger
            @elseif($application->status == 'hired') bg-primary
            @endif">
            {{ ucfirst($application->status) }}
          </span>
        </div>
        <div class="card-body">
          <div class="row g-4">
            <div class="col-md-6">
              <label class="text-muted small">Full Name</label>
              <p class="fw-bold mb-0">{{ $application->full_name }}</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Email Address</label>
              <p class="fw-bold mb-0">
                <a href="mailto:{{ $application->email }}">{{ $application->email }}</a>
              </p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Phone Number</label>
              <p class="fw-bold mb-0">
                <a href="tel:{{ $application->phone }}">{{ $application->phone }}</a>
              </p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Applied On</label>
              <p class="fw-bold mb-0">{{ $application->created_at->format('F d, Y H:i A') }}</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">LinkedIn Profile</label>
              <p class="fw-bold mb-0">
                @if($application->linkedin)
                  <a href="{{ $application->linkedin }}" target="_blank">View Profile</a>
                @else
                  <span class="text-muted">Not provided</span>
                @endif
              </p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Portfolio Website</label>
              <p class="fw-bold mb-0">
                @if($application->portfolio_url)
                  <a href="{{ $application->portfolio_url }}" target="_blank">Visit Website</a>
                @else
                  <span class="text-muted">Not provided</span>
                @endif
              </p>
            </div>
          </div>

          <hr>

          <div class="mb-4">
            <h6 class="mb-2">Cover Letter</h6>
            <div class="p-3 bg-light rounded">
              <p class="mb-0">{{ nl2br(e($application->cover_letter)) }}</p>
            </div>
          </div>

          @if($application->custom_fields)
            <div class="mb-4">
              <h6 class="mb-2">Additional Information</h6>
              <div class="p-3 bg-light rounded">
                <dl class="row mb-0">
                  @foreach($application->custom_fields as $key => $value)
                    <dt class="col-sm-4">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                    <dd class="col-sm-8">{{ $value }}</dd>
                  @endforeach
                </dl>
              </div>
            </div>
          @endif

          <!-- Resume Download -->
          <div class="mb-4">
            <h6 class="mb-2">Resume</h6>
            <div class="d-flex align-items-center gap-3">
              <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank" class="btn btn-primary">
                <i class="bi bi-file-pdf me-2"></i>Download Resume ({{ $application->resume_size }} KB)
              </a>
              <small class="text-muted">File: {{ $application->resume_filename }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Admin Notes -->
      <div class="card mt-3">
        <div class="card-header">
          <h5 class="mb-0">Admin Notes</h5>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.jobs.applications.update-status', $application->id) }}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="admin_notes" class="form-label">Internal Notes</label>
              <textarea name="admin_notes" class="form-control" id="admin_notes" rows="4">{{ old('admin_notes', $application->admin_notes) }}</textarea>
              <small class="form-text text-muted">These notes are only visible to admin users.</small>
            </div>
            
            <div class="mb-3">
              <label for="status" class="form-label">Update Status</label>
              <select name="status" class="form-select" required>
                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="hired" {{ $application->status == 'hired' ? 'selected' : '' }}>Hired</option>
              </select>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>Update Status
              </button>
              <a href="{{ route('admin.jobs.applications') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Job Information Sidebar -->
    <div class="col-lg-4">
      <div class="card sticky-top" style="top: 100px; z-index: 10;">
        <div class="card-header">
          <h5 class="mb-0">Position Applied</h5>
        </div>
        <div class="card-body">
          @if($application->job)
            <h6 class="fw-bold">{{ $application->job->title }}</h6>
            
            <div class="mt-3">
              <small class="text-muted d-block mb-1">Department</small>
              <strong>{{ $application->job->department }}</strong>
            </div>

            <div class="mt-3">
              <small class="text-muted d-block mb-1">Location</small>
              <strong>{{ $application->job->location }}</strong>
            </div>

            <div class="mt-3">
              <small class="text-muted d-block mb-1">Job Type</small>
              <span class="badge bg-primary">{{ $application->job->job_type }}</span>
            </div>

            <div class="mt-3">
              <small class="text-muted d-block mb-1">Experience Level</small>
              <strong>{{ $application->job->experience_level }}</strong>
            </div>

            <div class="mt-3">
              <small class="text-muted d-block mb-1">Salary Range</small>
              @if($application->job->min_salary && $application->job->max_salary)
                <strong>₹{{ number_format($application->job->min_salary) }} - ₹{{ number_format($application->job->max_salary) }} LPA</strong>
              @else
                <strong>Negotiable</strong>
              @endif
            </div>

            <hr>

            <a href="{{ route('admin.jobs.edit', $application->job->id) }}" class="btn btn-outline-primary btn-sm w-100">
              <i class="bi bi-pencil me-2"></i>Edit Job Posting
            </a>
          @else
            <p class="text-muted mb-0">Job information not available.</p>
          @endif
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card mt-3">
        <div class="card-header">
          <h5 class="mb-0">Quick Actions</h5>
        </div>
        <div class="card-body">
          <div class="d-grid gap-2">
            <a href="mailto:{{ $application->email }}?subject=Regarding your job application" class="btn btn-outline-primary">
              <i class="bi bi-envelope me-2"></i>Send Email
            </a>
            <a href="tel:{{ $application->phone }}" class="btn btn-outline-success">
              <i class="bi bi-telephone me-2"></i>Call Candidate
            </a>
            <button onclick="window.print()" class="btn btn-outline-secondary">
              <i class="bi bi-printer me-2"></i>Print Application
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
  .sticky-top {
    transition: all 0.3s ease;
  }
</style>
@endpush
