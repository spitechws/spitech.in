@extends('admin.layouts.app')

@section('title', 'Create Blog Post')

@section('content')
<div class="pagetitle">
  <h1><i class="bi bi-journal-text me-2"></i>Create Blog Post</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
      <li class="breadcrumb-item active">Create</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add New Blog Post</h5>
          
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
          
          <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Title <span class="text-danger">*</span></label>
              <div class="col-sm-10">
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                <small class="text-muted">Blog post title (max 255 characters)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Slug</label>
              <div class="col-sm-10">
                <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
                <small class="text-muted">Leave empty to auto-generate from title</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Short Description</label>
              <div class="col-sm-10">
                <textarea name="short_description" class="form-control" rows="3">{{ old('short_description') }}</textarea>
                <small class="text-muted">Brief summary of the blog post</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Content <span class="text-danger">*</span></label>
              <div class="col-sm-10">
                <textarea name="content" id="blogContent" class="form-control" rows="15" required>{{ old('content') }}</textarea>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Featured Image</label>
              <div class="col-sm-10">
                <input type="file" name="featured_image" class="form-control" accept="image/*">
                <small class="text-muted">Recommended size: 1200x600px (max 2MB)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Author Name</label>
              <div class="col-sm-10">
                <input type="text" name="author_name" class="form-control" value="{{ old('author_name', 'Admin') }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Category</label>
              <div class="col-sm-10">
                <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="e.g., Web Development, Digital Marketing">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Tags</label>
              <div class="col-sm-10">
                <input type="text" name="tags[]" class="form-control" placeholder="Press Enter to add tags">
                <small class="text-muted">Add relevant tags for your blog post</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Status</label>
              <div class="col-sm-10">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
                  <label class="form-check-label">Published</label>
                </div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Published Date</label>
              <div class="col-sm-10">
                <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at') }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Order</label>
              <div class="col-sm-10">
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                <small class="text-muted">Lower numbers appear first</small>
              </div>
            </div>
            
            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>Save Blog Post
              </button>
              <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle me-2"></i>Cancel
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('js')
<script>
// Initialize TinyMCE or CKEditor if available
if (typeof tinymce !== 'undefined') {
  tinymce.init({
    selector: '#blogContent',
    height: 500,
    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
  });
}
</script>
@endpush
