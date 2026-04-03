@extends('admin.layouts.app')

@section('title', 'Edit Slider')

@section('content')
<div class="pagetitle">
  <h1>Edit Slider</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.sliders.index') }}">Sliders</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Slider</h5>
          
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
          
          <form method="POST" action="{{ route('admin.sliders.update', $slider->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Slider Type <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="type" id="slider_type" class="form-select" required onchange="toggleSliderFields()">
                  <option value="image" {{ old('type', $slider->type) == 'image' ? 'selected' : '' }}>Image</option>
                  <option value="video" {{ old('type', $slider->type) == 'video' ? 'selected' : '' }}>Local Video (Max 5MB)</option>
                  <option value="youtube" {{ old('type', $slider->type) == 'youtube' ? 'selected' : '' }}>YouTube Video</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3" id="image_field" style="display: {{ old('type', $slider->type) == 'image' ? 'block' : 'none' }};">
              <label class="col-sm-3 col-form-label">Image</label>
              <div class="col-sm-9">
                @if($slider->image)
                  <div class="mb-2">
                    <img src="{{ asset('storage/' . $slider->image) }}" alt="Current Image" style="max-width: 300px; max-height: 200px;" class="rounded">
                    <p class="text-muted small mt-1">Current Image</p>
                  </div>
                @endif
                <input type="file" name="image" id="image_input" class="form-control" accept="image/*" onchange="previewImage(this)">
                <small class="text-muted">Leave blank to keep current image. Max size: 5MB. Formats: JPEG, PNG, JPG, GIF</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3" id="video_field" style="display: {{ old('type', $slider->type) == 'video' ? 'block' : 'none' }};">
              <label class="col-sm-3 col-form-label">Video</label>
              <div class="col-sm-9">
                @if($slider->video)
                  <div class="mb-2">
                    <video src="{{ asset('storage/' . $slider->video) }}" controls style="max-width: 300px; max-height: 200px;" class="rounded"></video>
                    <p class="text-muted small mt-1">Current Video</p>
                  </div>
                @endif
                <input type="file" name="video" id="video_input" class="form-control" accept="video/*" onchange="previewVideo(this)">
                <small class="text-muted">Leave blank to keep current video. Max size: 5MB. Formats: MP4, AVI, MOV, WMV</small>
                <div id="video_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3" id="youtube_field" style="display: {{ old('type', $slider->type) == 'youtube' ? 'block' : 'none' }};">
              <label class="col-sm-3 col-form-label">YouTube URL</label>
              <div class="col-sm-9">
                <input type="url" name="youtube_url" id="youtube_input" class="form-control" value="{{ old('youtube_url', $slider->youtube_url) }}" placeholder="https://www.youtube.com/watch?v=...">
                <small class="text-muted">Enter full YouTube video URL</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Title</label>
              <div class="col-sm-9">
                <input type="text" name="title" class="form-control" value="{{ old('title', $slider->title) }}" placeholder="Enter slider title">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Subtitle</label>
              <div class="col-sm-9">
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $slider->subtitle) }}" placeholder="Enter slider subtitle">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">CTA Button Text</label>
              <div class="col-sm-9">
                <input type="text" name="cta_button_text" class="form-control" value="{{ old('cta_button_text', $slider->cta_button_text) }}" placeholder="e.g., Shop Now">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">CTA Button Link</label>
              <div class="col-sm-9">
                <input type="text" name="cta_button_link" class="form-control" value="{{ old('cta_button_link', $slider->cta_button_link) }}" placeholder="e.g., /shop or https://example.com">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select" required>
                  <option value="active" {{ old('status', $slider->status) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status', $slider->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', $slider->order) }}" min="0">
                <small class="text-muted">Lower numbers appear first</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Update Slider</button>
              <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function toggleSliderFields() {
  const type = document.getElementById('slider_type').value;
  
  // Hide all fields
  document.getElementById('image_field').style.display = 'none';
  document.getElementById('video_field').style.display = 'none';
  document.getElementById('youtube_field').style.display = 'none';
  
  // Clear new file inputs
  document.getElementById('image_input').value = '';
  document.getElementById('video_input').value = '';
  document.getElementById('image_preview').innerHTML = '';
  document.getElementById('video_preview').innerHTML = '';
  
  // Show relevant field
  if (type === 'image') {
    document.getElementById('image_field').style.display = 'block';
  } else if (type === 'video') {
    document.getElementById('video_field').style.display = 'block';
  } else if (type === 'youtube') {
    document.getElementById('youtube_field').style.display = 'block';
  }
}

function previewImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('image_preview').innerHTML = '<img src="' + e.target.result + '" style="max-width: 300px; max-height: 200px; margin-top: 10px;" class="rounded">';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function previewVideo(input) {
  if (input.files && input.files[0]) {
    const file = input.files[0];
    const url = URL.createObjectURL(file);
    document.getElementById('video_preview').innerHTML = '<video src="' + url + '" controls style="max-width: 300px; max-height: 200px; margin-top: 10px;" class="rounded"></video>';
  }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  toggleSliderFields();
});
</script>
@endsection

