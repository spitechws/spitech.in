@extends('admin.layouts.app')

@section('title', 'Job Applications')

@section('content')
<div class="pagetitle">
  <h1>All Job Applications</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.jobs.index') }}">Jobs</a></li>
      <li class="breadcrumb-item active">Applications</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Received Applications</h5>
            <a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-primary">
              <i class="bi bi-arrow-left me-2"></i>Back to Jobs
            </a>
          </div>

          <!-- Filter by Status -->
          <div class="row g-3 mb-4">
            <div class="col-md-3">
              <div class="card border bg-primary text-white">
                <div class="card-body p-3 text-center">
                  <h3 class="mb-0">{{ \App\Models\JobApplication::where('status', 'pending')->count() }}</h3>
                  <small>Pending</small>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card border bg-info text-white">
                <div class="card-body p-3 text-center">
                  <h3 class="mb-0">{{ \App\Models\JobApplication::where('status', 'reviewed')->count() }}</h3>
                  <small>Reviewed</small>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card border bg-success text-white">
                <div class="card-body p-3 text-center">
                  <h3 class="mb-0">{{ \App\Models\JobApplication::where('status', 'shortlisted')->count() }}</h3>
                  <small>Shortlisted</small>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card border bg-danger text-white">
                <div class="card-body p-3 text-center">
                  <h3 class="mb-0">{{ \App\Models\JobApplication::where('status', 'rejected')->count() }}</h3>
                  <small>Rejected</small>
                </div>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Candidate Name</th>
                  <th>Position Applied</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Status</th>
                  <th>Applied Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($applications as $index => $app)
                  <tr>
                    <td>{{ $applications->firstItem() + $index }}</td>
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
                    <td>{{ $app->created_at->format('M d, Y H:i') }}</td>
                    <td>
                      <a href="{{ route('admin.jobs.applications.view', $app->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye me-1"></i>View Details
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

          @if($applications->hasPages())
            <div class="mt-3">
              {{ $applications->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
