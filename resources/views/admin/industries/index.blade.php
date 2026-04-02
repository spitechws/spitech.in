@extends('admin.layouts.app')

@section('title', 'Industries')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-building me-2"></i>Industries Management
                </h3>
                <a href="{{ route('admin.industries.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Industry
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

    <div class="card shadow-sm">
        <div class="card-body">
            @if($industries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Name</th>
                            <th>Icon</th>
                            <th>Solutions</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($industries as $industry)
                        <tr>
                            <td>{{ $industry->order }}</td>
                            <td>
                                <strong>{{ $industry->name }}</strong>
                                <br><small class="text-muted">{{ $industry->slug }}</small>
                            </td>
                            <td>
                                @if($industry->icon_class)
                                <i class="{{ $industry->icon_class }} fs-4"></i>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($industry->solutions && count($industry->solutions) > 0)
                                <span class="badge bg-info">{{ count($industry->solutions) }} solutions</span>
                                @else
                                <span class="text-muted">No solutions</span>
                                @endif
                            </td>
                            <td>
                                @if($industry->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.industries.edit', $industry->id) }}" class="btn btn-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.industries.show', $industry->id) }}" class="btn btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.industries.destroy', $industry->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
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
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="mt-3 text-muted">No industries found. Add your first industry!</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
