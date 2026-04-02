@extends('admin.layouts.app')

@section('title', 'Tools We Use')

@section('content')
<div class="pagetitle">
  <h1>Tools We Use</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Tools We Use</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Manage Tools & Technologies</h5>
          
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <div class="mb-3">
            <a href="{{ route('admin.tools.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle me-1"></i> Add New Tool
            </a>
          </div>

          <table class="table table-hover">
            <thead>
              <tr>
                <th width="60">Order</th>
                <th width="80">Logo</th>
                <th>Name</th>
                <th>Category</th>
                <th>Status</th>
                <th width="150">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($tools as $tool)
              <tr>
                <td>{{ $tool->order }}</td>
                <td>
                  @if($tool->logo)
                    <img src="{{ asset('storage/' . $tool->logo) }}" alt="{{ $tool->name }}" style="width: 40px; height: 40px; object-fit: contain;">
                  @elseif($tool->icon_class)
                    <i class="{{ $tool->icon_class }} fs-4"></i>
                  @endif
                </td>
                <td>
                  <strong>{{ $tool->name }}</strong>
                  @if($tool->description)
                    <br><small class="text-muted">{{ Str::limit($tool->description, 50) }}</small>
                  @endif
                </td>
                <td>
                  @if($tool->category)
                    <span class="badge bg-info">{{ $tool->category }}</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>
                  @if($tool->is_active)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-secondary">Inactive</span>
                  @endif
                </td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-outline-primary">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  <i class="bi bi-inbox fs-1"></i>
                  <p class="mt-2">No tools added yet.</p>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
