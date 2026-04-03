@extends('admin.layouts.app')

@section('title', 'Edit Job - ' . $job->title)

@section('content')
<div class="pagetitle">
  <h1>Create New Job Opening</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.jobs.index') }}">Jobs</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <h5 class="card-title mb-3 pb-2 border-bottom">Basic Information</h5>
            
            <div class="row g-3 mb-4">
              <div class="col-md-8">
                <label for="title" class="form-label">Job Title *</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                       id="title" value="{{ old('title', $job->title) }}" required>
                <small class="form-text text-muted">e.g., Senior PHP Developer, Digital Marketing Executive</small>
                @error('title')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4">
                <label for="job_type" class="form-label">Job Type *</label>
                <select name="job_type" class="form-select @error('job_type') is-invalid @enderror" required>
                  <option value="">Select...</option>
                  <option value="Full-time" {{ old('job_type', $job->job_type) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                  <option value="Part-time" {{ old('job_type', $job->job_type) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                  <option value="Remote" {{ old('job_type', $job->job_type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                  <option value="Internship" {{ old('job_type', $job->job_type) == 'Internship' ? 'selected' : '' }}>Internship</option>
                  <option value="Contract" {{ old('job_type', $job->job_type) == 'Contract' ? 'selected' : '' }}>Contract</option>
                </select>
                @error('job_type')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4">
                <label for="department" class="form-label">Department *</label>
                <input type="text" name="department" class="form-control @error('department') is-invalid @enderror" 
                       id="department" value="{{ old('department', $job->department) }}" required>
                <small class="form-text text-muted">e.g., Technology, Design, Marketing, HR</small>
                @error('department')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4">
                <label for="location" class="form-label">Location *</label>
                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                       id="location" value="{{ old('location', $job->location) }}" required>
                <small class="form-text text-muted">e.g., Bilaspur, Remote, Hybrid</small>
                @error('location')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4">
                <label for="experience_level" class="form-label">Experience Level *</label>
                <select name="experience_level" class="form-select @error('experience_level') is-invalid @enderror" required>
                  <option value="">Select...</option>
                  <option value="Fresher" {{ old('experience_level', $job->experience_level) == 'Fresher' ? 'selected' : '' }}>Fresher (0-1 years)</option>
                  <option value="Junior" {{ old('experience_level', $job->experience_level) == 'Junior' ? 'selected' : '' }}>Junior (1-3 years)</option>
                  <option value="Mid-Level" {{ old('experience_level', $job->experience_level) == 'Mid-Level' ? 'selected' : '' }}>Mid-Level (3-5 years)</option>
                  <option value="Senior" {{ old('experience_level', $job->experience_level) == 'Senior' ? 'selected' : '' }}>Senior (5+ years)</option>
                </select>
                @error('experience_level')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label for="min_salary" class="form-label">Min Salary (LPA)</label>
                <input type="number" step="0.01" name="min_salary" class="form-control @error('min_salary') is-invalid @enderror" 
                       id="min_salary" value="{{ old('min_salary', $job->min_salary) }}">
                @error('min_salary')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label for="max_salary" class="form-label">Max Salary (LPA)</label>
                <input type="number" step="0.01" name="max_salary" class="form-control @error('max_salary') is-invalid @enderror" 
                       id="max_salary" value="{{ old('max_salary', $job->max_salary) }}">
                @error('max_salary')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label for="vacancies" class="form-label">Number of Vacancies *</label>
                <input type="number" name="vacancies" class="form-control @error('vacancies') is-invalid @enderror" 
                       id="vacancies" value="{{ old('vacancies', $job->vacancies) }}" min="1" required>
                @error('vacancies')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label for="deadline" class="form-label">Application Deadline *</label>
                <input type="date" name="deadline" class="form-control @error('deadline') is-invalid @enderror" 
                       id="deadline" value="{{ old('deadline', $job->deadline->format('Y-m-d')) }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                @error('deadline')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Job Details -->
            <h5 class="card-title mb-3 pb-2 border-bottom">Job Details</h5>
            
            <div class="mb-4">
              <label for="description" class="form-label">Job Description *</label>
              <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                        id="description" rows="6" required>{{ old('description', $job->description) }}</textarea>
              <small class="form-text text-muted">Describe the role, company overview, and key responsibilities</small>
              @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="responsibilities" class="form-label">Key Responsibilities *</label>
              <textarea name="responsibilities" class="form-control @error('responsibilities') is-invalid @enderror" 
                        id="responsibilities" rows="6" required>{{ old('responsibilities', $job->responsibilities) }}</textarea>
              <small class="form-text text-muted">List the main duties and responsibilities (one per line)</small>
              @error('responsibilities')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="requirements" class="form-label">Requirements & Skills *</label>
              <textarea name="requirements" class="form-control @error('requirements') is-invalid @enderror" 
                        id="requirements" rows="6" required>{{ old('requirements', $job->requirements) }}</textarea>
              <small class="form-text text-muted">List required skills, qualifications, and experience (one per line)</small>
              @error('requirements')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="benefits" class="form-label">Benefits & Perks</label>
              <textarea name="benefits" class="form-control @error('benefits') is-invalid @enderror" 
                        id="benefits" rows="4">{{ old('benefits', $job->benefits) }}</textarea>
              <small class="form-text text-muted">Mention health benefits, bonuses, work-life balance, etc.</small>
              @error('benefits')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Additional Settings -->
            <h5 class="card-title mb-3 pb-2 border-bottom">Additional Settings</h5>
            
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="order" class="form-label">Display Order</label>
                <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" 
                       id="order" value="{{ old('order', $job->order) }}" min="0">
                <small class="form-text text-muted">Lower numbers appear first</small>
                @error('order')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 d-flex align-items-end">
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $job->is_active) ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_active">
                    <strong>Active</strong> - Show this job opening on website
                  </label>
                </div>
              </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex justify-content-between">
              <a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Cancel
              </a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-2"></i>Update Job Opening
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
  .form-control:focus,
  .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
  }
</style>
@endpush
