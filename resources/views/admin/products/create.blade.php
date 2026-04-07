@extends('admin.layouts.app')

@section('title', 'Create Product')

@section('content')
<div class="pagetitle">
  <h1>Create Product</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
      <li class="breadcrumb-item active">Create</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add New Product</h5>
          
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
          
          <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="ProductForm">
            @csrf
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Product Name <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="text" name="name" id="Product_name" class="form-control" value="{{ old('name') }}" placeholder="Enter Product name" onkeyup="generateSlug()">
                <small class="text-muted">Product name/title</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Slug</label>
              <div class="col-sm-9">
                <input type="text" name="slug" id="Product_slug" class="form-control" value="{{ old('slug') }}" placeholder="Product-url-slug">
                <small class="text-muted">Leave blank to auto-generate from name. URL: /Product/<span id="slug_preview">slug</span></small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Short Description</label>
              <div class="col-sm-9">
                <textarea name="short_description" class="form-control" rows="3" placeholder="Brief description (shown on listing)">{{ old('short_description') }}</textarea>
                <small class="text-muted">Brief description shown on Product listing</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Full Description</label>
              <div class="col-sm-9">
                <textarea name="description" id="description_editor" class="form-control ckeditor" rows="6">{{ old('description') }}</textarea>
                <small class="text-muted">Detailed description shown on Product detail page (supports HTML & rich formatting)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Features</label>
              <div class="col-sm-9">
                <div id="features_container">
                  <div class="feature-item mb-2 d-flex align-items-center gap-2">
                    <input type="text" name="features[]" class="form-control feature-input" placeholder="Enter feature (e.g., 24/7 Support)">
                    <button type="button" class="btn btn-danger btn-sm remove-feature" title="Remove feature">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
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
                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number') }}" placeholder="+91 1234567890">
                <small class="text-muted">WhatsApp number for inquiry (with country code, e.g., +91 1234567890)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Product Image</label>
              <div class="col-sm-9">
                <input type="file" name="image" id="image_input" class="form-control" accept="image/*" onchange="previewImage(this)">
                <small class="text-muted">Max size: 5MB. Formats: JPEG, PNG, JPG, GIF</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Icon Class (Optional)</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <input type="text" name="icon" id="icon_input" class="form-control" value="{{ old('icon') }}" placeholder="bi bi-code" onkeyup="updateIconPreview()">
                  <button class="btn btn-outline-secondary" type="button" onclick="openIconPicker()" title="Select Icon">
                    <i class="bi bi-emoji-smile"></i> Pick Icon
                  </button>
                </div>
                <small class="text-muted">Bootstrap Icons class (e.g., bi bi-code). Leave empty to use image.</small>
                <div id="icon_preview" class="mt-2 fs-1 text-theme"></div>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Meta Keywords</label>
              <div class="col-sm-9">
                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords') }}" placeholder="keyword1, keyword2, keyword3">
                <small class="text-muted">SEO keywords (comma separated)</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Meta Description</label>
              <div class="col-sm-9">
                <textarea name="meta_description" class="form-control" rows="3" placeholder="Meta description for SEO">{{ old('meta_description') }}</textarea>
                <small class="text-muted">SEO meta description</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select">
                  <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <small class="text-muted">Set to Active to show on website immediately</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                <small class="text-muted">Lower numbers appear first in listing</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Create Product</button>
              <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Select Bootstrap Icon</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <!-- Code/Tech Icons -->
          <div class="col-12"><h6>Code & Technology</h6></div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-code')">
              <i class="bi bi-code fs-2 d-block mb-2"></i>bi bi-code
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-laptop')">
              <i class="bi bi-laptop fs-2 d-block mb-2"></i>bi bi-laptop
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-phone')">
              <i class="bi bi-phone fs-2 d-block mb-2"></i>bi bi-phone
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-display')">
              <i class="bi bi-display fs-2 d-block mb-2"></i>bi bi-display
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-hdd')">
              <i class="bi bi-hdd fs-2 d-block mb-2"></i>bi bi-hdd
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-database')">
              <i class="bi bi-database fs-2 d-block mb-2"></i>bi bi-database
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-wifi')">
              <i class="bi bi-wifi fs-2 d-block mb-2"></i>bi bi-wifi
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-bug')">
              <i class="bi bi-bug fs-2 d-block mb-2"></i>bi bi-bug
            </button>
          </div>
          
          <!-- Business Icons -->
          <div class="col-12"><h6>Business & Marketing</h6></div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-graph-up')">
              <i class="bi bi-graph-up fs-2 d-block mb-2"></i>bi bi-graph-up
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-cart')">
              <i class="bi bi-cart fs-2 d-block mb-2"></i>bi bi-cart
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-megaphone')">
              <i class="bi bi-megaphone fs-2 d-block mb-2"></i>bi bi-megaphone
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-bullseye')">
              <i class="bi bi-bullseye fs-2 d-block mb-2"></i>bi bi-bullseye
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-currency-dollar')">
              <i class="bi bi-currency-dollar fs-2 d-block mb-2"></i>bi bi-currency-dollar
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-chat-left-text')">
              <i class="bi bi-chat-left-text fs-2 d-block mb-2"></i>bi bi-chat-left-text
            </button>
          </div>
          
          <!-- Communication Icons -->
          <div class="col-12"><h6>Communication</h6></div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-envelope')">
              <i class="bi bi-envelope fs-2 d-block mb-2"></i>bi bi-envelope
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-telephone')">
              <i class="bi bi-telephone fs-2 d-block mb-2"></i>bi bi-telephone
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-chat-dots')">
              <i class="bi bi-chat-dots fs-2 d-block mb-2"></i>bi bi-chat-dots
            </button>
          </div>
          <div class="col-md-3 col-4 text-center">
            <button class="btn btn-outline-primary w-100 p-3" onclick="selectIcon('bi bi-send')">
              <i class="bi bi-send fs-2 d-block mb-2"></i>bi bi-send
            </button>
          </div>
        </div>
        <div class="mt-3">
          <small class="text-muted">More icons available at <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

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

// Icon preview
function updateIconPreview() {
    const iconClass = document.getElementById('icon_input').value;
    const iconPreview = document.getElementById('icon_preview');
    
    if (iconClass) {
        iconPreview.innerHTML = '<i class="' + iconClass + '"></i>';
    } else {
        iconPreview.innerHTML = '';
    }
}

// Open icon picker modal
function openIconPicker() {
    const iconModal = new bootstrap.Modal(document.getElementById('iconPickerModal'));
    iconModal.show();
}

// Select icon from picker
function selectIcon(iconClass) {
    document.getElementById('icon_input').value = iconClass;
    updateIconPreview();
    bootstrap.Modal.getInstance(document.getElementById('iconPickerModal')).hide();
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

// Initialize icon preview on page load
document.addEventListener('DOMContentLoaded', function() {
    updateIconPreview();
});
</script>
@endpush

