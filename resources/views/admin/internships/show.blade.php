@extends('admin.layouts.app')

@section('title', 'View Internship Application')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0"><i class="bi bi-briefcase me-2"></i>Internship Application Details</h1>
                <a href="{{ route('admin.internships.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Applications
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Application Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted">Personal Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="140"><strong>Name:</strong></td>
                                    <td>{{ $application->full_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><a href="mailto:{{ $application->email }}">{{ $application->email }}</a></td>
                                </tr>
                                <tr>
                                    <td><strong>Phone:</strong></td>
                                    <td>{{ $application->phone }}</td>
                                </tr>
                                <tr>
                                    <td><strong>WhatsApp:</strong></td>
                                    <td>{{ $application->whatsapp ?? 'Not provided' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted">Educational Details</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="140"><strong>Qualification:</strong></td>
                                    <td>{{ $application->qualification }}</td>
                                </tr>
                                <tr>
                                    <td><strong>College:</strong></td>
                                    <td>{{ $application->college ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Graduation Year:</strong></td>
                                    <td>{{ $application->graduation_year ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Skills:</strong></td>
                                    <td>{{ $application->skills ?? 'Not provided' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted">Internship Preferences</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="140"><strong>Domain:</strong></td>
                                    <td><span class="badge bg-primary">{{ $application->domain }}</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>{{ $application->duration }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Mode:</strong></td>
                                    <td>{{ $application->mode }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Start Date:</strong></td>
                                    <td>{{ $application->start_date ? \Carbon\Carbon::parse($application->start_date)->format('d M Y') : 'Not specified' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted">Application Status</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="140"><strong>Status:</strong></td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'reviewed' => 'info',
                                                'shortlisted' => 'success',
                                                'rejected' => 'danger',
                                                'hired' => 'primary'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$application->status] ?? 'secondary' }}">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Applied On:</strong></td>
                                    <td>{{ $application->created_at ? $application->created_at->format('d M Y, h:i A') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td>{{ $application->updated_at ? $application->updated_at->format('d M Y, h:i A') : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6 class="text-muted">Why do you want this internship?</h6>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $application->why_internship }}</p>
                        </div>
                    </div>

                    @if($application->projects)
                    <div class="mb-3">
                        <h6 class="text-muted">Projects/Portfolio Links</h6>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $application->projects }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <h6 class="text-muted">Resume/CV</h6>
                        <a href="{{ route('admin.internships.download-resume', $application->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-download me-1"></i>Download Resume
                        </a>
                    </div>
                </div>
            </div>

            <!-- Update Status Card -->
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Update Application Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.internships.update-status', $application->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">New Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                    <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="hired" {{ $application->status == 'hired' ? 'selected' : '' }}>Hired</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="admin_notes" class="form-label">Admin Notes</label>
                                <input type="text" class="form-control" id="admin_notes" name="admin_notes" value="{{ $application->admin_notes }}" placeholder="Add internal notes">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="mailto:{{ $application->email }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-envelope me-2"></i>Send Email
                        </a>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $application->phone) }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-telephone me-2"></i>Call Now
                        </a>
                        @if($application->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $application->whatsapp) }}" target="_blank" class="list-group-item list-group-item-action">
                            <i class="bi bi-whatsapp me-2"></i>WhatsApp
                        </a>
                        @elseif($application->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $application->phone) }}" target="_blank" class="list-group-item list-group-item-action">
                            <i class="bi bi-whatsapp me-2"></i>WhatsApp
                        </a>
                        @endif
                        <a href="{{ route('admin.internships.index') }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-list-ul me-2"></i>View All Applications
                        </a>
                    </div>
                </div>
            </div>

            @if($application->status == 'pending')
            <div class="alert alert-warning mt-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Pending Review!</strong><br>
                This application hasn't been reviewed yet.
            </div>
            @endif

            @if($application->status == 'shortlisted')
            <div class="alert alert-success mt-3">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Shortlisted!</strong><br>
                This candidate has been shortlisted for the next round.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
