@extends('admin.layouts.app')

@section('title', 'Create Advertisement')

@section('content')
<div class="pagetitle">
  <h1>Create Advertisement</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.advertisements.index') }}">Advertisements</a></li>
      <li class="breadcrumb-item active">Create</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add New Advertisement</h5>
          
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <form method="POST" action="{{ route('admin.advertisements.store') }}" enctype="multipart/form-data" id="advertisementForm">
            @csrf
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Advertisement Name <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter advertisement name" required>
                <small class="text-muted">Name of the advertisement</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Image <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="file" name="image" id="image_input" class="form-control" accept="image/*" onchange="previewImage(this)" required>
                <small class="text-muted">Max size: 5MB. Formats: JPEG, PNG, JPG, GIF, SVG, WebP. Recommended: 300x400px or larger</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Heading</label>
              <div class="col-sm-9">
                <input type="text" name="heading" class="form-control" value="{{ old('heading') }}" placeholder="Enter heading text (shown below image)">
                <small class="text-muted">Optional: Heading text displayed below the image</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Link URL</label>
              <div class="col-sm-9">
                <input type="url" name="link" class="form-control" value="{{ old('link') }}" placeholder="https://example.com">
                <small class="text-muted">Optional: URL where users will be redirected when clicking the ad</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select">
                  <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                <small class="text-muted">Lower numbers appear first (top to bottom)</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Create Advertisement</button>
              <a href="{{ route('admin.advertisements.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
// Image preview
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image_preview').innerHTML = 
                '<img src="' + e.target.result + '" style="max-width: 300px; max-height: 300px; margin-top: 10px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

