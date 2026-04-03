@extends('admin.layouts.app')

@section('title', 'View Stat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between gap-4 pt-sm-3 pb-sm-0 mb-4">
                <h4 class="mb-sm-0 fs-18 fw-semibold">Stat Details</h4>
                <div class="ms-sm-auto flex-sm-order-last d-flex gap-3 align-items-center">
                    <a href="{{ route('admin.stats.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left align-bottom me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Stat Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="fw-semibold text-muted mb-2">Icon Preview</label>
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded">
                            <i class="fa-solid {{ $stat->icon }} fs-2 text-primary"></i>
                            <span class="fs-5">{{ $stat->icon }}</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="fw-semibold text-muted mb-2">Title</label>
                        <p class="fs-5">{{ $stat->title }}</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="fw-semibold text-muted mb-2">Value</label>
                            <p class="fs-4 text-success fw-bold">{{ $stat->value }}+</p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-semibold text-muted mb-2">Display Order</label>
                            <p class="fs-5">{{ $stat->order }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="fw-semibold text-muted mb-2">Status</label>
                        @if($stat->is_active)
                            <span class="badge bg-success-subtle text-success fs-14 px-3 py-2">Active</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger fs-14 px-3 py-2">Inactive</span>
                        @endif
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.stats.edit', $stat->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil align-bottom me-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.stats.destroy', $stat->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-trash align-bottom me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
