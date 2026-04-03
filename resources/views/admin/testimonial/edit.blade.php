@extends('admin.layouts.app')

@section('content')
<div class="pagetitle">
    <h1>Edit Testimonial</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.testimonial.index') }}">Testimonials</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Edit Testimonial</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.testimonial.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Testimonial Type -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Testimonial Type <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="type_video" value="video" {{ $testimonial->type === 'video' ? 'checked' : '' }} onchange="toggleTestimonialForm()">
                                    <label class="form-check-label" for="type_video">
                                        <i class="bi bi-youtube text-danger"></i> Video Testimonial (YouTube)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="type_text" value="text" {{ $testimonial->type === 'text' ? 'checked' : '' }} onchange="toggleTestimonialForm()">
                                    <label class="form-check-label" for="type_text">
                                        <i class="bi bi-chat-quote text-info"></i> Text Testimonial
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Common Fields -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $testimonial->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="designation" class="form-label">Designation</label>
                                <input type="text" class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" value="{{ old('designation', $testimonial->designation) }}" placeholder="e.g., CEO at Company">
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $testimonial->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Video Testimonial Fields -->
                        <div id="video_fields">
                            <div class="mb-3">
                                <label for="video_url" class="form-label">YouTube Video URL <span class="text-danger">*</span></label>
                                <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url', $testimonial->video_url) }}" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/...">
                                @error('video_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($testimonial->thumbnail && !$testimonial->use_default_thumbnail)
                                <div class="mb-3">
                                    <label class="form-label">Current Thumbnail</label><br>
                                    <img src="{{ asset('storage/' . $testimonial->thumbnail) }}" alt="Thumbnail" style="max-width: 300px; border-radius: 8px;">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="thumbnail" class="form-label">Update Custom Thumbnail (Optional)</label>
                                <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" id="thumbnail" name="thumbnail" accept="image/*">
                                <small class="text-muted">Leave empty to keep current thumbnail or use YouTube's default</small>
                                @error('thumbnail')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="use_default_thumbnail" name="use_default_thumbnail" value="1" {{ $testimonial->use_default_thumbnail ? 'checked' : '' }}>
                                <label class="form-check-label" for="use_default_thumbnail">Use YouTube's default thumbnail</label>
                            </div>
                        </div>

                        <!-- Text Testimonial Fields -->
                        <div id="text_fields" style="display: none;">
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <select class="form-select @error('rating') is-invalid @enderror" id="rating" name="rating">
                                    <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Stars)</option>
                                    <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Stars)</option>
                                    <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 Stars)</option>
                                    <option value="2" {{ old('rating', $testimonial->rating) == 2 ? 'selected' : '' }}>⭐⭐ (2 Stars)</option>
                                    <option value="1" {{ old('rating', $testimonial->rating) == 1 ? 'selected' : '' }}>⭐ (1 Star)</option>
                                </select>
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($testimonial->image)
                                <div class="mb-3">
                                    <label class="form-label">Current Photo</label><br>
                                    <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="image" class="form-label">Update Photo (Optional)</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current photo</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">Display Order</label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $testimonial->order) }}" min="0">
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $testimonial->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.testimonial.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Testimonial
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleTestimonialForm() {
    const isVideo = document.querySelector('input[name="type"][value="video"]').checked;
    const videoFields = document.getElementById('video_fields');
    const textFields = document.getElementById('text_fields');
    const videoUrlInput = document.getElementById('video_url');
    
    if (isVideo) {
        videoFields.style.display = 'block';
        textFields.style.display = 'none';
        videoUrlInput.required = true;
    } else {
        videoFields.style.display = 'none';
        textFields.style.display = 'block';
        videoUrlInput.required = false;
        videoUrlInput.value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleTestimonialForm();
});
</script>
@endsection
