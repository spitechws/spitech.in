@extends('admin.layouts.app')

@section('title', 'Industry Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-eye me-2"></i>Industry Details
                </h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.industries.edit', $industry->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Industry
                    </a>
                    <a href="{{ route('admin.industries.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Information -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i>{{ $industry->name }}</h5>
                </div>
                <div class="card-body">
                    <!-- Slug -->
                    <div class="mb-4">
                        <label class="text-muted small">Slug</label>
                        <div class="bg-light p-2 rounded">
                            <code>{{ $industry->slug }}</code>
                        </div>
                    </div>

                    <!-- Short Description -->
                    @if($industry->short_description)
                    <div class="mb-4">
                        <label class="text-muted small">Short Description</label>
                        <p class="mb-0">{{ $industry->short_description }}</p>
                    </div>
                    @endif

                    <!-- Full Description -->
                    @if($industry->description)
                    <div class="mb-4">
                        <label class="text-muted small">Full Description</label>
                        <p class="mb-0" style="white-space: pre-wrap;">{{ $industry->description }}</p>
                    </div>
                    @endif

                    <!-- Solutions -->
                    @if($industry->solutions && count($industry->solutions) > 0)
                    <div class="mb-4">
                        <label class="text-muted small">Solutions We Provide</label>
                        <div class="mt-2">
                            @foreach($industry->solutions as $solution)
                                <span class="badge bg-info me-1 mb-1">
                                    <i class="bi bi-check-circle"></i> {{ $solution }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Information -->
        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Status</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Current Status</label>
                        <div>
                            @if($industry->is_active)
                                <span class="badge bg-success fs-6">
                                    <i class="bi bi-check-circle"></i> Active
                                </span>
                            @else
                                <span class="badge bg-danger fs-6">
                                    <i class="bi bi-x-circle"></i> Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Display Order</label>
                        <div><strong>{{ $industry->order }}</strong></div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Icon Class</label>
                        <div>
                            @if($industry->icon_class)
                                <i class="{{ $industry->icon_class }} fs-3 text-primary"></i>
                                <div class="mt-1"><code>{{ $industry->icon_class }}</code></div>
                            @else
                                <span class="text-muted">No icon set</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-gear me-2"></i>Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.industries.edit', $industry->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit This Industry
                        </a>
                        <form action="{{ route('admin.industries.destroy', $industry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this industry?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash"></i> Delete Industry
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Metadata Card -->
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Timestamps</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="text-muted small">Created At</label>
                        <div>{{ $industry->created_at->format('M d, Y - h:i A') }}</div>
                    </div>
                    <div>
                        <label class="text-muted small">Updated At</label>
                        <div>{{ $industry->updated_at->format('M d, Y - h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
