@extends('admin.layouts.app')

@section('title', 'Our Strength Stats')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between gap-4 pt-sm-3 pb-sm-0 mb-4">
                <h4 class="mb-sm-0 fs-18 fw-semibold">Our Strength Statistics</h4>
                <div class="ms-sm-auto flex-sm-order-last d-flex gap-3 align-items-center">
                    <a href="{{ route('admin.stats.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg align-bottom me-1"></i> Add New Stat
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Icon</th>
                                    <th>Title</th>
                                    <th>Value</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats as $stat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <i class="fa-solid {{ $stat->icon }} fs-4 text-primary"></i>
                                    </td>
                                    <td class="fw-semibold">{{ $stat->title }}</td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success fs-13">
                                            {{ $stat->value }}+
                                        </span>
                                    </td>
                                    <td>{{ $stat->order }}</td>
                                    <td>
                                        @if($stat->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.stats.edit', $stat->id) }}" class="btn btn-sm btn-soft-warning btn-icon" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.stats.destroy', $stat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this stat?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-soft-danger btn-icon" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox fs-1 text-muted"></i>
                                        <p class="text-muted mt-2">No statistics found. Click "Add New Stat" to create one.</p>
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
@endsection
