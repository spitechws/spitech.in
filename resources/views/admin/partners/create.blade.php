@extends('admin.layouts.app')

@section('title', 'Create Partner')

@section('content')
<div class="pagetitle">
  <h1>Create Partner / Portal</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.partners.index') }}">Partners</a></li>
      <li class="breadcrumb-item active">Create</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add New Partner / Portal</h5>
          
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
          
          <form method="POST" action="{{ route('admin.partners.store') }}" enctype="multipart/form-data" id="partnerForm">
            @csrf
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Partner/Portal Name <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter partner/portal name" required>
                <small class="text-muted">Name of the partner or portal</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Logo</label>
              <div class="col-sm-9">
                <input type="file" name="logo" id="logo_input" class="form-control" accept="image/*" onchange="previewImage(this)">
                <small class="text-muted">Max size: 5MB. Formats: JPEG, PNG, JPG, GIF, SVG. Recommended: Square logo with transparent background</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Short Description</label>
              <div class="col-sm-9">
                <textarea name="short_description" class="form-control" rows="2" placeholder="Brief description (shown on front of card)">{{ old('short_description') }}</textarea>
                <small class="text-muted">Brief description shown on flip card front (max 50 chars recommended)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Full Description</label>
              <div class="col-sm-9">
                <textarea name="description" class="form-control" rows="4" placeholder="Full description (shown on back of card)">{{ old('description') }}</textarea>
                <small class="text-muted">Detailed description shown on flip card back</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Portal URL <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="url" name="portal_url" class="form-control" value="{{ old('portal_url') }}" placeholder="https://portal.example.com" required>
                <small class="text-muted">URL where users will be redirected when clicking the card</small>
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
              <button type="submit" class="btn btn-primary">Create Partner</button>
              <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">Cancel</a>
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
                '<img src="' + e.target.result + '" style="max-width: 200px; max-height: 200px; margin-top: 10px; background: #f8f9fa; padding: 10px; border-radius: 8px; object-fit: contain;">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

