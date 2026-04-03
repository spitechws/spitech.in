@extends('admin.layouts.app')

@section('title', 'View Role')

@section('content')
<div class="pagetitle">
  <h1>View Role</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
      <li class="breadcrumb-item active">View</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">{{ $role->display_name }}</h5>
            <div>
              <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning text-white">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
              </a>
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <p><strong>Role Name:</strong> <code>{{ $role->name }}</code></p>
              <p><strong>Display Name:</strong> {{ $role->display_name }}</p>
              <p><strong>Status:</strong> 
                <span class="badge bg-{{ $role->is_active ? 'success' : 'secondary' }}">
                  {{ $role->is_active ? 'Active' : 'Inactive' }}
                </span>
              </p>
            </div>
            <div class="col-md-6">
              <p><strong>Users:</strong> {{ $role->users()->count() }}</p>
              <p><strong>Permissions:</strong> {{ $role->permissions->count() }}</p>
              <p><strong>Created:</strong> {{ $role->created_at->format('M d, Y') }}</p>
            </div>
          </div>
          
          @if($role->description)
            <div class="mb-3">
              <strong>Description:</strong>
              <p class="text-muted">{{ $role->description }}</p>
            </div>
          @endif
          
          <hr>
          
          <h5 class="card-title mb-3">Permissions</h5>
          
          @php
            $permissionsByModule = $role->permissions->groupBy('module');
          @endphp
          
          @if($permissionsByModule->count() > 0)
            @foreach($permissionsByModule as $module => $modulePermissions)
              <div class="card mb-3">
                <div class="card-header">
                  <strong>{{ ucfirst($module) }}</strong> ({{ $modulePermissions->count() }} permissions)
                </div>
                <div class="card-body">
                  <div class="row">
                    @foreach($modulePermissions as $permission)
                      <div class="col-md-4 mb-2">
                        <span class="badge bg-primary">{{ $permission->name }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <div class="alert alert-info">
              No permissions assigned to this role.
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

