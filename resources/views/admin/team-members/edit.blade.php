@extends('admin.layouts.app')

@section('title', 'Edit Team Member')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Edit Team Member
                </h3>
                <a href="{{ route('admin.team-members.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.team-members.update', $teamMember->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $teamMember->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Designation -->
                        <div class="mb-4">
                            <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" value="{{ old('designation', $teamMember->designation) }}" placeholder="e.g., Founder & CEO, Senior Developer" required>
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Message/Quote -->
                        <div class="mb-4">
                            <label for="message" class="form-label">Message / Quote</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="4" placeholder="Enter a motivational message or quote...">{{ old('message', $teamMember->message) }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">This will appear on their card</small>
                        </div>

                        <!-- Department -->
                        <div class="mb-4">
                            <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                            <select class="form-select @error('department') is-invalid @enderror" id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="leadership" {{ old('department', $teamMember->department) === 'leadership' ? 'selected' : '' }}>Leadership</option>
                                <option value="development" {{ old('department', $teamMember->department) === 'development' ? 'selected' : '' }}>Development</option>
                                <option value="design" {{ old('department', $teamMember->department) === 'design' ? 'selected' : '' }}>Design</option>
                                <option value="marketing" {{ old('department', $teamMember->department) === 'marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="support" {{ old('department', $teamMember->department) === 'support' ? 'selected' : '' }}>Support</option>
                                <option value="team" {{ old('department', $teamMember->department) === 'team' ? 'selected' : '' }}>General Team</option>
                            </select>
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stats -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="experience_years" class="form-label">Years of Experience</label>
                                    <input type="number" class="form-control @error('experience_years') is-invalid @enderror" id="experience_years" name="experience_years" value="{{ old('experience_years', $teamMember->experience_years) }}" min="0" placeholder="e.g., 15">
                                    @error('experience_years')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Will show as "X+ Years Experience"</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="projects_count" class="form-label">Projects Count</label>
                                    <input type="number" class="form-control @error('projects_count') is-invalid @enderror" id="projects_count" name="projects_count" value="{{ old('projects_count', $teamMember->projects_count) }}" min="0" placeholder="e.g., 500">
                                    @error('projects_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Will show as "X+ Projects Delivered"</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Photo Upload -->
                        <div class="mb-4">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Recommended: 800x800px or larger</small>
                            
                            <div class="mt-3 text-center" id="photo-preview">
                                @if($teamMember->photo)
                                    <img src="{{ asset('storage/' . $teamMember->photo) }}" style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px;">
                                @else
                                    <div style="width: 150px; height: 150px; background: linear-gradient(135deg, #0e3556 0%, #1a4a7a 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                        <i class="bi bi-person" style="font-size: 60px; color: white;"></i>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Order -->
                        <div class="mb-4">
                            <label for="order" class="form-label">Display Order</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $teamMember->order) }}" min="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>

                        <!-- Toggle Switches -->
                        <div class="mb-4">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $teamMember->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    <strong>Featured (Leadership)</strong>
                                    <br><small class="text-muted">Show in leadership section</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $teamMember->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <strong>Active</strong>
                                    <br><small class="text-muted">Show on website</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Submit Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Team Member
                    </button>
                    <a href="{{ route('admin.team-members.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Photo preview
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo-preview').innerHTML = `
                <img src="${e.target.result}" style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px;">
            `;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection
