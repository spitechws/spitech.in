@extends('admin.layouts.app')

@section('title', 'Edit Industry')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>Edit Industry
                </h3>
                <a href="{{ route('admin.industries.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.industries.update', $industry->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label">Industry Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $industry->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="mb-4">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $industry->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Leave blank to auto-generate from name</small>
                        </div>

                        <!-- Short Description -->
                        <div class="mb-4">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea class="form-control @error('short_description') is-invalid @enderror" id="short_description" name="short_description" rows="3">{{ old('short_description', $industry->short_description) }}</textarea>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Full Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Full Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6">{{ old('description', $industry->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Solutions -->
                        <div class="mb-4">
                            <label class="form-label">Solutions We Provide</label>
                            <div id="solutions-container">
                                @if($industry->solutions && count($industry->solutions) > 0)
                                    @foreach($industry->solutions as $index => $solution)
                                        <div class="input-group mb-2">
                                            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                            <input type="text" class="form-control solution-input" name="solutions[]" value="{{ $solution }}" placeholder="Enter solution name">
                                            <button type="button" class="btn btn-outline-danger remove-solution" title="Remove">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                        <input type="text" class="form-control solution-input" name="solutions[]" placeholder="e.g., School ERP, Learning Management">
                                        <button type="button" class="btn btn-outline-danger remove-solution" title="Remove">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-solution">
                                <i class="bi bi-plus-circle"></i> Add Another Solution
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Icon Class -->
                        <div class="mb-4">
                            <label for="icon_class" class="form-label">Icon Class</label>
                            <input type="text" class="form-control @error('icon_class') is-invalid @enderror" id="icon_class" name="icon_class" value="{{ old('icon_class', $industry->icon_class) }}" placeholder="bi bi-building">
                            @error('icon_class')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Bootstrap icon class (e.g., bi bi-building)</small>
                        </div>

                        <!-- Order -->
                        <div class="mb-4">
                            <label for="order" class="form-label">Display Order</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $industry->order) }}" min="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="is_active" class="form-label">Status</label>
                            <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
                                <option value="1" {{ old('is_active', $industry->is_active) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') === false && !$industry->is_active ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preview Card -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Preview</h6>
                                <div class="text-center p-3">
                                    <i id="preview-icon" class="{{ $industry->icon_class ?? 'bi bi-building' }} fs-1 text-primary"></i>
                                    <h5 id="preview-name" class="mt-2">{{ $industry->name }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Submit Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Industry
                    </button>
                    <a href="{{ route('admin.industries.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Live preview
document.getElementById('name').addEventListener('input', function() {
    document.getElementById('preview-name').textContent = this.value || '{{ $industry->name }}';
});

document.getElementById('icon_class').addEventListener('input', function() {
    const icon = document.getElementById('preview-icon');
    icon.className = this.value || 'bi bi-building fs-1 text-primary';
});

// Add solution button
document.getElementById('add-solution').addEventListener('click', function() {
    const container = document.getElementById('solutions-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
        <input type="text" class="form-control solution-input" name="solutions[]" placeholder="Enter solution name">
        <button type="button" class="btn btn-outline-danger remove-solution" title="Remove">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
    updateRemoveButtons();
});

// Remove solution buttons
function updateRemoveButtons() {
    document.querySelectorAll('.remove-solution').forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.remove();
        });
    });
}
updateRemoveButtons();

// Auto-generate slug from name
document.getElementById('name').addEventListener('blur', function() {
    const slugInput = document.getElementById('slug');
    if (!slugInput.value) {
        slugInput.value = this.value.toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
    }
});
</script>
@endpush
@endsection
