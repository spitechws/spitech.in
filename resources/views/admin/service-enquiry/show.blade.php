@extends('admin.layouts.app')

@section('title', 'View Enquiry')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-headset me-2"></i>Service Enquiry #{{ $serviceEnquiry->id }}
                </h3>
                <a href="{{ route('admin.service-enquiry.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Customer Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="text-muted small">Customer Name</label>
                            <h5 class="mb-0">{{ $serviceEnquiry->name }}</h5>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Email Address</label>
                            <div>
                                <a href="mailto:{{ $serviceEnquiry->email }}" class="text-decoration-none">
                                    {{ $serviceEnquiry->email }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Phone Number</label>
                            <div>
                                <a href="tel:{{ $serviceEnquiry->phone }}" class="text-decoration-none">
                                    {{ $serviceEnquiry->phone }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Service Interested In</label>
                            <h5 class="mb-0">
                                @if($serviceEnquiry->service_name)
                                    <span class="badge bg-info">{{ $serviceEnquiry->service_name }}</span>
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-comment-dots me-2"></i>Message</h5>
                </div>
                <div class="card-body">
                    @if($serviceEnquiry->message)
                        <p class="mb-0" style="white-space: pre-wrap;">{{ $serviceEnquiry->message }}</p>
                    @else
                        <p class="text-muted mb-0">No message provided.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($serviceEnquiry->is_read)
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Read</span>
                            @else
                                <span class="badge bg-warning"><i class="fas fa-envelope me-1"></i>New</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Submitted On</label>
                        <div>{{ $serviceEnquiry->created_at ? $serviceEnquiry->created_at->format('M d, Y - h:i A') : 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Last Updated</label>
                        <div>{{ $serviceEnquiry->updated_at ? $serviceEnquiry->updated_at->format('M d, Y - h:i A') : 'N/A' }}</div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $serviceEnquiry->phone) }}" target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i>Chat on WhatsApp
                        </a>
                        <a href="mailto:{{ $serviceEnquiry->email }}" class="btn btn-primary">
                            <i class="fas fa-envelope me-2"></i>Send Email
                        </a>
                        <a href="tel:{{ $serviceEnquiry->phone }}" class="btn btn-outline-primary">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <form action="{{ route('admin.service-enquiry.destroy', $serviceEnquiry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-2"></i>Delete Enquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
