@extends('admin.layouts.app')

@section('title', 'Edit Service Category')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between gap-4 pt-sm-3 pb-sm-0 mb-4">
                <h4 class="mb-sm-0 fs-18 fw-semibold">Edit Service Category</h4>
                <div class="ms-sm-auto d-flex gap-3 align-items-center">
                    <a href="{{ route('admin.service-categories.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ri-alert-line me-2"></i>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Category: {{ $service_category->name }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.service-categories.update', $service_category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $service_category->name) }}" required placeholder="e.g., Web Development">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="icon_class" class="form-label">Icon Class</label>
                                <input type="text" name="icon_class" class="form-control" value="{{ old('icon_class', $service_category->icon_class) }}" placeholder="e.g., bi bi-code">
                                <small class="text-muted">Bootstrap Icons classes</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Category description">{{ old('description', $service_category->description) }}</textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="parent_id" class="form-label">Parent Category (Optional)</label>
                                <select name="parent_id" class="form-select">
                                    <option value="">-- None (Top Level) --</option>
                                    @foreach($parentCategories as $parent)
                                        <option value="{{ $parent->id }}" {{ old('parent_id', $service_category->parent_id) == $parent->id ? 'selected' : '' }}>
                                            {{ $parent->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Leave empty for parent category</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">Display Order</label>
                                <input type="number" name="order" class="form-control" value="{{ old('order', $service_category->order) }}" min="0">
                                <small class="text-muted">Lower numbers appear first</small>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_parent" value="1" {{ old('is_parent', $service_category->is_parent) ? 'checked' : '' }}>
                                    <label class="form-check-label">Is Parent Category?</label>
                                    <small class="text-muted d-block">Can have subcategories</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="show_in_menu" value="1" {{ old('show_in_menu', $service_category->show_in_menu) ? 'checked' : '' }}>
                                    <label class="form-check-label">Show in Menu?</label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="status" value="1" {{ old('status', $service_category->status) == 'active' ? 'checked' : '' }}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> Update Category
                            </button>
                            <a href="{{ route('admin.service-categories.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
