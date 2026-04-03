@extends('admin.layouts.app')

@section('title', 'Add Tool')

@section('content')
<div class="pagetitle">
  <h1>Add New Tool</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.tools.index') }}">Tools</a></li>
      <li class="breadcrumb-item active">Add New</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Tool Information</h5>
          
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

          <form action="{{ route('admin.tools.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Tool Name <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g., Laravel, React, MySQL">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Slug</label>
              <div class="col-sm-9">
                <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="Auto-generated if empty">
                <small class="text-muted">Leave empty for auto-generation</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Description</label>
              <div class="col-sm-9">
                <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the tool">{{ old('description') }}</textarea>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Category</label>
              <div class="col-sm-9">
                <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="e.g., Framework, Database, Frontend">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Icon Class</label>
              <div class="col-sm-9">
                <input type="text" name="icon_class" class="form-control" value="{{ old('icon_class') }}" placeholder="e.g., bi bi-code-slash">
                <small class="text-muted">Bootstrap Icons or FontAwesome classes</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Logo Image</label>
              <div class="col-sm-9">
                <input type="file" name="logo" class="form-control" accept="image/*">
                <small class="text-muted">Upload tool logo (max 2MB)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Display Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                <small class="text-muted">Lower numbers appear first</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status</label>
              <div class="col-sm-9">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                  <label class="form-check-label">Active</label>
                </div>
              </div>
            </div>
            
            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-1"></i> Create Tool
              </button>
              <a href="{{ route('admin.tools.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle me-1"></i> Cancel
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
