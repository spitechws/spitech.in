@extends('admin.layouts.app')

@section('title', 'Edit Stat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between gap-4 pt-sm-3 pb-sm-0 mb-4">
                <h4 class="mb-sm-0 fs-18 fw-semibold">Edit Stat</h4>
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
                    <h5 class="card-title mb-0">Update Stat Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.stats.update', $stat->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $stat->title) }}" required 
                                   placeholder="e.g., Years Experience">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="value" class="form-label">Value <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('value') is-invalid @enderror" 
                                       id="value" name="value" value="{{ old('value', $stat->value) }}" required min="0"
                                       placeholder="e.g., 12">
                                @error('value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">Icon Class <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                       id="icon" name="icon" value="{{ old('icon', $stat->icon) }}" required
                                       placeholder="e.g., fa-award">
                                <small class="text-muted">Use FontAwesome 6 icon classes (e.g., fa-users, fa-trophy)</small>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">Display Order <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                       id="order" name="order" value="{{ old('order', $stat->order) }}" required min="0"
                                       placeholder="e.g., 0">
                                <small class="text-muted">Lower numbers appear first</small>
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3 d-flex align-items-center">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           id="is_active" name="is_active" {{ old('is_active', $stat->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <a href="{{ route('admin.stats.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save align-bottom me-1"></i> Update Stat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
