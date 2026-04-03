@extends('admin.layouts.app')

@section('title', 'Edit Page')

@section('content')
<div class="pagetitle">
  <h1>Edit Page</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.pages.index') }}">Pages</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Page</h5>
          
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
          
          <form method="POST" action="{{ route('admin.pages.update', $page->id) }}" enctype="multipart/form-data" id="pageForm">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Title <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="text" name="title" id="page_title" class="form-control" value="{{ old('title', $page->title) }}" placeholder="Enter page title" onkeyup="generateSlug()">
                <small class="text-muted">Page heading/title</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Slug</label>
              <div class="col-sm-9">
                <input type="text" name="slug" id="page_slug" class="form-control" value="{{ old('slug', $page->slug) }}" placeholder="page-url-slug">
                <small class="text-muted">URL: /page/<span id="slug_preview">{{ $page->slug }}</span></small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Content <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <textarea name="content" id="editor" class="form-control" rows="10">{{ old('content', $page->content) }}</textarea>
                <small class="text-muted">Page content with rich text editor</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Featured Image</label>
              <div class="col-sm-9">
                @if($page->image)
                  <div class="mb-2">
                    <img src="{{ asset('storage/' . $page->image) }}" alt="Current Image" style="max-width: 300px; max-height: 200px;" class="rounded">
                    <p class="text-muted small mt-1">Current Image (Standard: 1200x600px)</p>
                    <div class="mt-2">
                      <label class="form-check-label">
                        <input type="checkbox" name="delete_image" value="1" class="form-check-input" id="delete_image">
                        Delete this image
                      </label>
                    </div>
                  </div>
                @endif
                <input type="file" name="image" id="image_input" class="form-control" accept="image/*" onchange="previewImage(this)">
                <small class="text-muted">Recommended: 1200x600px. Max size: 5MB. Formats: JPEG, PNG, JPG, GIF</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Meta Keywords</label>
              <div class="col-sm-9">
                <textarea name="meta_keywords" class="form-control" rows="2" placeholder="keyword1, keyword2, keyword3">{{ old('meta_keywords', $page->meta_keywords) }}</textarea>
                <small class="text-muted">Comma-separated keywords for SEO</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Meta Description</label>
              <div class="col-sm-9">
                <textarea name="meta_description" class="form-control" rows="3" placeholder="Page description for search engines">{{ old('meta_description', $page->meta_description) }}</textarea>
                <small class="text-muted">Brief description for SEO (150-160 characters recommended)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select">
                  <option value="active" {{ old('status', $page->status) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status', $page->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', $page->order) }}" min="0">
                <small class="text-muted">Lower numbers appear first in listing</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Update Page</button>
              <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<!-- CKEditor 5 CSS -->
<style>
.ck-editor__editable {
    min-height: 300px;
}
</style>
@endpush

@push('scripts')
<!-- CKEditor 5 CDN - Classic build with custom upload adapter -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
let editorInstance;

// Custom upload adapter for CKEditor
class MyUploadAdapter {
    constructor(loader) {
        this.loader = loader;
    }

    upload() {
        return this.loader.file
            .then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);

                fetch('{{ route("admin.upload-image") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: data
                })
                .then(response => response.json())
                .then(result => {
                    if (result.url) {
                        resolve({ default: result.url });
                    } else {
                        reject(result.error || 'Upload failed');
                    }
                })
                .catch(error => {
                    reject(error);
                });
            }));
    }

    abort() {
        // Handle abort if needed
    }
}

function MyCustomUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        return new MyUploadAdapter(loader);
    };
}

// Initialize CKEditor with color and image upload
ClassicEditor
    .create(document.querySelector('#editor'), {
        extraPlugins: [MyCustomUploadAdapterPlugin],
        toolbar: {
            items: [
                'heading', '|',
                'bold', 'italic', 'underline', 'strikethrough', '|',
                'fontColor', 'fontBackgroundColor', '|',
                'link', 'bulletedList', 'numberedList', '|',
                'outdent', 'indent', '|',
                'blockQuote', 'insertTable', '|',
                'imageUpload', 'mediaEmbed', '|',
                'undo', 'redo'
            ]
        },
        language: 'en',
        image: {
            toolbar: [
                'imageTextAlternative',
                'imageStyle:full',
                'imageStyle:side'
            ]
        },
        table: {
            contentToolbar: [
                'tableColumn',
                'tableRow',
                'mergeTableCells'
            ]
        }
    })
    .then(editor => {
        editorInstance = editor;
    })
    .catch(error => {
        console.error('CKEditor initialization error:', error);
        // Fallback: try without color plugins
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'strikethrough', '|',
                        'link', 'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'blockQuote', 'insertTable', '|',
                        'imageUpload', 'mediaEmbed', '|',
                        'undo', 'redo'
                    ]
                },
                language: 'en'
            })
            .then(editor => {
                editorInstance = editor;
            })
            .catch(err => {
                console.error('CKEditor fallback error:', err);
            });
    });

// Update textarea before form submit
document.getElementById('pageForm').addEventListener('submit', function(e) {
    // Ensure CKEditor content is saved to textarea before submit
    if (editorInstance) {
        editorInstance.updateSourceElement();
    }
});

// Generate slug from title
function generateSlug() {
    const title = document.getElementById('page_title').value;
    const slugInput = document.getElementById('page_slug');
    const slugPreview = document.getElementById('slug_preview');
    
    if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
        const slug = title.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        slugInput.value = slug;
        slugInput.dataset.autoGenerated = 'true';
        slugPreview.textContent = slug || 'slug';
    }
}

// Manual slug edit
document.getElementById('page_slug').addEventListener('input', function() {
    this.dataset.autoGenerated = 'false';
    document.getElementById('slug_preview').textContent = this.value || 'slug';
});

// Image preview
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image_preview').innerHTML = 
                '<img src="' + e.target.result + '" style="max-width: 300px; max-height: 200px; margin-top: 10px;" class="rounded">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

