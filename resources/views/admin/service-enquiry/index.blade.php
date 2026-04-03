@extends('admin.layouts.app')

@section('title', 'Service Enquiries')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-headset me-2"></i>Service Enquiries
                    <span class="badge bg-primary">{{ $enquiries->total() }}</span>
                </h3>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0"><i class="fas fa-inbox me-2"></i>All Enquiries</h5>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-end">
                        <input type="text" class="form-control form-control-sm" placeholder="Search enquiries..." id="searchBox">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($enquiries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enquiries as $enquiry)
                        <tr class="{{ $enquiry->is_read ? 'table-light' : '' }}" style="{{ !$enquiry->is_read ? 'background: rgba(13, 110, 253, 0.05);' : '' }}">
                            <td><strong>#{{ $enquiry->id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-initials me-2" style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                                        {{ strtoupper(substr($enquiry->name, 0, 1)) }}
                                    </div>
                                    <strong>{{ $enquiry->name }}</strong>
                                </div>
                            </td>
                            <td>
                                <a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>
                            </td>
                            <td>
                                <a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a>
                            </td>
                            <td>
                                @if($enquiry->service_name)
                                <span class="badge bg-info">{{ $enquiry->service_name }}</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $enquiry->created_at->format('M d, Y') }}</td>
                            <td>
                                @if($enquiry->is_read)
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Read</span>
                                @else
                                <span class="badge bg-warning"><i class="fas fa-envelope me-1"></i>New</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.service-enquiry.show', $enquiry->id) }}" class="btn btn-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.service-enquiry.destroy', $enquiry->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No enquiries yet</h5>
                <p class="text-muted">When users submit service enquiries, they'll appear here.</p>
            </div>
            @endif
        </div>
        @if($enquiries->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $enquiries->links() }}
        </div>
        @endif
    </div>
</div>

<style>
.avatar-initials {
    flex-shrink: 0;
}
.table tbody tr {
    transition: all 0.2s ease;
}
.table tbody tr:hover {
    transform: translateX(3px);
}
</style>

<script>
// Search functionality
document.getElementById('searchBox').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection
