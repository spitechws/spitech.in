@extends('admin.layouts.app')

@section('title', 'Job Management')

@section('content')
<div class="pagetitle">
  <h1>Job Openings Management</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Jobs</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <!-- Tabs Navigation -->
          <ul class="nav nav-tabs" id="jobsTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="all-jobs-tab" data-bs-toggle="tab" data-bs-target="#all-jobs" type="button" role="tab">
                <i class="bi bi-briefcase"></i> All Jobs
                @php
                  $activeJobsCount = \App\Models\Job::where('is_active', true)->count();
                @endphp
                <span class="badge bg-primary ms-1">{{ $activeJobsCount }}</span>
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="applications-tab" data-bs-toggle="tab" data-bs-target="#applications" type="button" role="tab">
                <i class="bi bi-inbox"></i> Job Applications
                @php
                  $pendingCount = \App\Models\JobApplication::where('status', 'pending')->count();
                @endphp
                @if($pendingCount > 0)
                  <span class="badge bg-danger ms-1">{{ $pendingCount }}</span>
                @endif
              </button>
            </li>
            
          </ul>

          <!-- Tab Content -->
          <div class="tab-content pt-3" id="jobsTabsContent">
            <!-- All Jobs Tab -->
            <div class="tab-pane fade show active" id="all-jobs" role="tabpanel">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Current Openings</h5>
                <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">
                  <i class="bi bi-plus-circle me-2"></i>Add New Job
                </a>
              </div>

              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              @endif

              <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="25%">Title</th>
                      <th width="15%">Department</th>
                      <th width="12%">Location</th>
                      <th width="10%">Type</th>
                      <th width="10%">Vacancies</th>
                      <th width="10%">Status</th>
                      <th width="8%">Deadline</th>
                      <th width="5%" class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($jobs as $index => $job)
                      <tr>
                        <td>{{ $jobs->firstItem() + $index }}</td>
                        <td>
                          <strong>{{ $job->title }}</strong>
                          <br>
                          <small class="text-muted">{{ $job->experience_level }}</small>
                        </td>
                        <td>{{ $job->department }}</td>
                        <td>{{ $job->location }}</td>
                        <td>
                          <span class="badge 
                            @if($job->job_type == 'Full-time') bg-primary
                            @elseif($job->job_type == 'Part-time') bg-info
                            @elseif($job->job_type == 'Remote') bg-success
                            @elseif($job->job_type == 'Internship') bg-warning
                            @else bg-secondary
                            @endif">
                            {{ $job->job_type }}
                          </span>
                        </td>
                        <td>{{ $job->vacancies }}</td>
                        <td>
                          @if($job->is_active)
                            <span class="badge bg-success">Active</span>
                          @else
                            <span class="badge bg-secondary">Inactive</span>
                          @endif
                        </td>
                        <td>
                          <small class="{{ $job->deadline < now() ? 'text-danger' : '' }}">
                            {{ $job->deadline->format('M d, Y') }}
                          </small>
                        </td>
                        <td class="text-end">
                          <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-outline-primary">
                              <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('job-details', $job->slug) }}" class="btn btn-outline-info" target="_blank">
                              <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this job?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash"></i>
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="9" class="text-center py-4">
                          <i class="bi bi-folder-x display-4 text-muted mb-3"></i>
                          <p class="text-muted">No jobs posted yet. Click "Add New Job" to create one.</p>
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              @if($jobs->hasPages())
                <div class="mt-3">
                  {{ $jobs->links() }}
                </div>
              @endif
            </div>

            <!-- Applications Tab -->
            <div class="tab-pane fade" id="applications" role="tabpanel">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Job Applications</h5>
                <a href="{{ route('admin.jobs.applications') }}" class="btn btn-primary">
                  <i class="bi bi-arrow-right me-2"></i>View All Applications
                </a>
              </div>

              @php
                $recentApplications = \App\Models\JobApplication::with('job')
                  ->orderBy('created_at', 'desc')
                  ->limit(10)
                  ->get();
              @endphp

              <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="20%">Candidate</th>
                      <th width="20%">Position</th>
                      <th width="15%">Email</th>
                      <th width="12%">Phone</th>
                      <th width="10%">Status</th>
                      <th width="10%">Applied On</th>
                      <th width="8%" class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($recentApplications as $index => $app)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                          <strong>{{ $app->full_name }}</strong>
                          <br>
                          <small class="text-muted">Resume: {{ $app->resume_filename }}</small>
                        </td>
                        <td>{{ $app->job->title ?? 'N/A' }}</td>
                        <td>{{ $app->email }}</td>
                        <td>{{ $app->phone }}</td>
                        <td>
                          <span class="badge 
                            @if($app->status == 'pending') bg-warning
                            @elseif($app->status == 'reviewed') bg-info
                            @elseif($app->status == 'shortlisted') bg-success
                            @elseif($app->status == 'rejected') bg-danger
                            @elseif($app->status == 'hired') bg-primary
                            @endif">
                            {{ ucfirst($app->status) }}
                          </span>
                        </td>
                        <td>{{ $app->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                          <a href="{{ route('admin.jobs.applications.view', $app->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> View
                          </a>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="8" class="text-center py-4">
                          <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                          <p class="text-muted">No applications received yet.</p>
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

          
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
  .nav-tabs .nav-link {
    color: #495057;
  }
  
  .nav-tabs .nav-link.active {
    color: #ffffff;
    font-weight: 600;
  }
</style>
@endpush
