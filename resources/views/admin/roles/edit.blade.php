@extends('admin.layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="pagetitle">
  <h1>Edit Role</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Role Details</h5>
          
          <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label for="name" class="col-sm-2 col-form-label">Role Name *</label>
              <div class="col-sm-10">
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" placeholder="e.g., admin, moderator, instructor">
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="display_name" class="col-sm-2 col-form-label">Display Name *</label>
              <div class="col-sm-10">
                <input type="text" class="form-control @error('display_name') is-invalid @enderror" id="display_name" name="display_name" value="{{ old('display_name', $role->display_name) }}" placeholder="e.g., Administrator, Moderator, Instructor">
                @error('display_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="description" class="col-sm-2 col-form-label">Description</label>
              <div class="col-sm-10">
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Describe the role and its responsibilities">{{ old('description', $role->description) }}</textarea>
                @error('description')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-sm-10 offset-sm-2">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $role->is_active) ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_active">
                    Active Role
                  </label>
                </div>
              </div>
            </div>
            
            <hr>
            
            <h5 class="card-title mb-3">Permissions</h5>
            <p class="text-muted">Select the permissions that this role should have access to.</p>
            
            @php
              $rolePermissionIds = $role->permissions->pluck('id')->toArray();
            @endphp
            
            @foreach($permissions as $module => $modulePermissions)
              <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <strong>{{ ucfirst($module) }}</strong>
                  <div>
                    <a href="#" class="text-decoration-none select-all-permissions" data-module="{{ $module }}">Select All</a> | 
                    <a href="#" class="text-decoration-none clear-all-permissions" data-module="{{ $module }}">Clear</a>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    @foreach($modulePermissions as $permission)
                      <div class="col-md-4 mb-2">
                        <div class="form-check">
                          <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission_{{ $permission->id }}" data-module="{{ $module }}" {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}>
                          <label class="form-check-label" for="permission_{{ $permission->id }}">
                            {{ $permission->name }}
                          </label>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            @endforeach
            
            <div class="row">
              <div class="col-sm-10 offset-sm-2">
                <button type="submit" class="btn btn-primary">Update Role</button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Select All functionality
  document.querySelectorAll('.select-all-permissions').forEach(function(link) {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const module = this.getAttribute('data-module');
      document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(function(checkbox) {
        checkbox.checked = true;
      });
    });
  });
  
  // Clear All functionality
  document.querySelectorAll('.clear-all-permissions').forEach(function(link) {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const module = this.getAttribute('data-module');
      document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(function(checkbox) {
        checkbox.checked = false;
      });
    });
  });
});
</script>
@endpush
@endsection

