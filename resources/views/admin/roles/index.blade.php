@extends('admin.layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
<div class="pagetitle">
  <h1>Roles & Permissions</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Settings</li>
      <li class="breadcrumb-item active">Roles & Permissions</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Roles</h5>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Create Role
            </a>
          </div>
          
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <div class="row">
            @forelse($roles as $role)
              <div class="col-md-6 mb-4">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-start">
                      <div class="flex-shrink-0">
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                      </div>
                      <div class="flex-grow-1 ms-3">
                        <h5 class="card-title mb-1">{{ $role->display_name }}
                          <span class="badge bg-{{ $role->is_active ? 'success' : 'secondary' }} ms-2">
                            {{ $role->is_active ? 'Active' : 'Inactive' }}
                          </span>
                        </h5>
                        <p class="text-muted mb-2">{{ $role->description ?? 'No description' }}</p>
                        <div class="d-flex gap-3 mb-3">
                          <small class="text-muted">
                            <i class="bi bi-people"></i> {{ $role->users()->count() }} users
                          </small>
                          <small class="text-muted">
                            <i class="bi bi-key"></i> {{ $role->permissions->count() }} permissions
                          </small>
                        </div>
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-sm btn-info text-white" title="View">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                            <i class="bi bi-pencil"></i>
                          </a>
                          @if(!in_array($role->name, ['admin', 'user']))
                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                              </button>
                            </form>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @empty
              <div class="col-12">
                <div class="alert alert-info">
                  No roles found. <a href="{{ route('admin.roles.create') }}">Create your first role</a>
                </div>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

