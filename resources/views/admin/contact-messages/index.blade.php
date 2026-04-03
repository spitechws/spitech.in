@extends('admin.layouts.app')

@section('title', 'Contact Messages')

@section('content')
<div class="pagetitle">
    <h1><i class="bi bi-envelope-paper me-2"></i>Contact Messages</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Messages</li>
        </ol>
    </nav>
</div>

<div class="container-fluid">
    <!-- Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card primary">
                <div class="card-icon"><i class="bi bi-envelope"></i></div>
                <h6>Total Messages</h6>
                <h3>{{ $messages->total() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="card-icon"><i class="bi bi-envelope-open"></i></div>
                <h6>New Messages</h6>
                <h3>{{ $messages->where('is_read', false)->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="card-icon"><i class="bi bi-check-circle"></i></div>
                <h6>Read Messages</h6>
                <h3>{{ $messages->where('is_read', true)->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="card-icon"><i class="bi bi-calendar"></i></div>
                <h6>This Month</h6>
                <h3>{{ $messages->where('created_at', '>=', now()->startOfMonth())->count() }}</h3>
            </div>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="row mb-3">
        <div class="col-md-12">
            <form action="{{ route('admin.contact-messages.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group flex-grow-1">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, email, phone or message..." 
                           value="{{ request('search') }}">
                </div>
                <select name="status" class="form-select" style="width: 200px;">
                    <option value="">All Status</option>
                    <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Unread</option>
                    <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
                @endif
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                        <tr class="{{ $message->is_read ? 'table-light' : 'table-active fw-bold' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $message->name }}</td>
                            <td>
                                <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                            </td>
                            <td>{{ $message->phone ?? '-' }}</td>
                            <td>{{ $message->service ?? 'N/A' }}</td>
                            <td>{{ $message->created_at ? $message->created_at->diffForHumans() : 'N/A' }}</td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge bg-secondary">Read</span>
                                @else
                                    <span class="badge bg-warning">New</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.contact-messages.show', $message) }}" class="btn btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(!$message->is_read)
                                    <form action="{{ route('admin.contact-messages.mark-as-read', ['message' => $message->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" title="Mark as Read">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <form action="{{ route('admin.contact-messages.destroy', ['message' => $message->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            @if($messages->hasPages())
            <div class="mt-3">
                {{ $messages->links() }}
            </div>
            @endif
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="mt-3">No Messages Yet</h4>
                <p class="text-muted">When visitors submit the contact form, their messages will appear here.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
