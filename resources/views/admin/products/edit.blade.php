@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="pagetitle">
  <h1>Edit Product</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Product</h5>
          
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
          
          <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" id="ProductForm">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Product Name <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="text" name="name" id="Product_name" class="form-control" value="{{ old('name', $product->name) }}" placeholder="Enter Product name" onkeyup="generateSlug()">
                <small class="text-muted">Product name/title</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Slug</label>
              <div class="col-sm-9">
                <input type="text" name="slug" id="Product_slug" class="form-control" value="{{ old('slug', $product->slug) }}" placeholder="Product-url-slug">
                <small class="text-muted">URL: /Product/<span id="slug_preview">{{ $product->slug }}</span></small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Short Description</label>
              <div class="col-sm-9">
                <textarea name="short_description" class="form-control" rows="3" placeholder="Brief description (shown on listing)">{{ old('short_description', $product->short_description) }}</textarea>
                <small class="text-muted">Brief description shown on Product listing</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Full Description</label>
              <div class="col-sm-9">
                <textarea name="description" id="description_editor" class="form-control ckeditor" rows="6">{{ old('description', is_array($product->description) ? json_encode($product->description) : $product->description) }}</textarea>
                <small class="text-muted">Detailed description shown on Product detail page (supports HTML & rich formatting)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Features</label>
              <div class="col-sm-9">
                <div id="features_container">
                  @if($product->features && is_array($product->features))
                    @foreach($product->features as $index => $feature)
                      <div class="feature-item mb-2 d-flex align-items-center gap-2">
                        <input type="text" name="features[]" class="form-control feature-input" value="{{ is_array($feature) ? json_encode($feature) : $feature }}" placeholder="Enter feature (e.g., 24/7 Support)">
                        <button type="button" class="btn btn-danger btn-sm remove-feature" title="Remove feature">
                          <i class="bi bi-trash"></i>
                        </button>
                      </div>
                    @endforeach
                  @else
                    <div class="feature-item mb-2 d-flex align-items-center gap-2">
                      <input type="text" name="features[]" class="form-control feature-input" placeholder="Enter feature (e.g., 24/7 Support)">
                      <button type="button" class="btn btn-danger btn-sm remove-feature" title="Remove feature">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  @endif
                </div>
                <button type="button" class="btn btn-success btn-sm mt-2" id="add_feature_btn">
                  <i class="bi bi-plus-circle"></i> Add Feature
                </button>
                <small class="text-muted d-block mt-1">Add key features of your Product</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">WhatsApp Number</label>
              <div class="col-sm-9">
                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $product->whatsapp_number) }}" placeholder="+91 1234567890">
                <small class="text-muted">WhatsApp number for inquiry (with country code, e.g., +91 1234567890)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Product Image</label>
              <div class="col-sm-9">
                @if($product->image)
                  <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image" style="max-width: 300px; max-height: 200px;" class="rounded">
                    <p class="text-muted small mt-1">Current Image</p>
                    <div class="mt-2">
                      <label class="form-check-label">
                        <input type="checkbox" name="delete_image" value="1" class="form-check-input" id="delete_image">
                        Delete this image
                      </label>
                    </div>
                  </div>
                @endif
                <input type="file" name="image" id="image_input" class="form-control" accept="image/*" onchange="previewImage(this)">
                <small class="text-muted">Leave blank to keep current image. Max size: 5MB. Formats: JPEG, PNG, JPG, GIF</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Meta Keywords</label>
              <div class="col-sm-9">
                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $product->meta_keywords) }}" placeholder="keyword1, keyword2, keyword3">
                <small class="text-muted">SEO keywords (comma separated)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Meta Description</label>
              <div class="col-sm-9">
                <textarea name="meta_description" class="form-control" rows="3" placeholder="Meta description for SEO">{{ old('meta_description', $product->meta_description) }}</textarea>
                <small class="text-muted">SEO meta description</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select">
                  <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', $product->order) }}" min="0">
                <small class="text-muted">Lower numbers appear first in listing</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Update Product</button>
              <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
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
// Generate slug from name
function generateSlug() {
    const name = document.getElementById('Product_name').value;
    const slugInput = document.getElementById('Product_slug');
    const slugPreview = document.getElementById('slug_preview');
    
    if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
        const slug = name.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        slugInput.value = slug;
        slugInput.dataset.autoGenerated = 'true';
        slugPreview.textContent = slug || 'slug';
    }
}

// Dynamic features management
document.addEventListener('DOMContentLoaded', function() {
    const featuresContainer = document.getElementById('features_container');
    const addFeatureBtn = document.getElementById('add_feature_btn');
    
    // Add new feature field
    addFeatureBtn.addEventListener('click', function() {
        const newFeatureDiv = document.createElement('div');
        newFeatureDiv.className = 'feature-item mb-2 d-flex align-items-center gap-2';
        newFeatureDiv.innerHTML = `
            <input type="text" name="features[]" class="form-control feature-input" placeholder="Enter feature (e.g., 24/7 Support)">
            <button type="button" class="btn btn-danger btn-sm remove-feature" title="Remove feature">
                <i class="bi bi-trash"></i>
            </button>
        `;
        featuresContainer.appendChild(newFeatureDiv);
    });
    
    // Remove feature field (event delegation)
    featuresContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature')) {
            const featureItem = e.target.closest('.feature-item');
            // Don't remove the last field
            if (featuresContainer.querySelectorAll('.feature-item').length > 1) {
                featureItem.remove();
            } else {
                alert('At least one feature is required!');
            }
        }
    });
});

// Initialize CKEditor for description
if (typeof ClassicEditor !== 'undefined') {
    ClassicEditor
        .create(document.querySelector('#description_editor'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                'blockQuote', 'insertTable', '|',
                'undo', 'redo'
            ],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            }
        })
        .catch(error => {
            console.error('There was a problem initializing CKEditor.', error);
        });
}

// Manual slug edit
document.getElementById('Product_slug').addEventListener('input', function() {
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

