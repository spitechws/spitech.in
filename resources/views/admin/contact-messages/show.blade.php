@extends('admin.layouts.app')

@section('title', 'View Message')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0"><i class="bi bi-envelope-open me-2"></i>Contact Message Details</h1>
                <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Messages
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

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Message Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-muted mb-1">Message</h6>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $message->message }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted">Sender Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="120"><strong>Name:</strong></td>
                                    <td>{{ $message->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                                </tr>
                                <tr>
                                    <td><strong>Phone:</strong></td>
                                    <td>{{ $message->phone ?? 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Service:</strong></td>
                                    <td>{{ $message->service ?? 'Not specified' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted">Message Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="120"><strong>Received:</strong></td>
                                    <td>{{ $message->created_at ? $message->created_at->format('d M Y, h:i A') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($message->is_read)
                                            <span class="badge bg-secondary">Read</span>
                                        @else
                                            <span class="badge bg-warning">New</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>IP Address:</strong></td>
                                    <td>{{ $message->ip_address ?? 'Not recorded' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        @if(!$message->is_read)
                        <form action="{{ route('admin.contact-messages.mark-as-read', ['message' => $message->id]) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i> Mark as Read
                            </button>
                        </form>
                        @endif
                        
                        <a href="mailto:{{ $message->email }}?subject=Re: Your inquiry about {{ $message->service ?? 'our services' }}" class="btn btn-primary">
                            <i class="bi bi-reply me-1"></i> Reply via Email
                        </a>
                        
                        @if($message->phone)
                        <a href="tel:{{ $message->phone }}" class="btn btn-outline-primary">
                            <i class="bi bi-telephone me-1"></i> Call Now
                        </a>
                        @endif
                        
                        <form action="{{ route('admin.contact-messages.destroy', ['message' => $message->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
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
                        <a href="mailto:{{ $message->email }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-envelope me-2"></i> Send Email
                        </a>
                        @if($message->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" class="list-group-item list-group-item-action">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp
                        </a>
                        @endif
                        <a href="{{ route('admin.contact-messages.index') }}" class="list-group-item list-group-item-action">
                            <i class="bi bi-list-ul me-2"></i> View All Messages
                        </a>
                    </div>
                </div>
            </div>

            @if(!$message->is_read)
            <div class="alert alert-warning mt-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>New Message!</strong><br>
                This message hasn't been read yet.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
