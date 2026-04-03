@extends('admin.layouts.app')

@section('title', 'Admin Users')

@section('content')
<div class="pagetitle">
  <h1>Admin Users</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Settings</li>
      <li class="breadcrumb-item active">Admin Users</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Admin Users</h5>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Admin User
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
          
          <form method="GET" action="{{ route('admin.users.index') }}" class="mb-3">
            <div class="row">
              <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search users by name, email, or phone..." value="{{ request('search') }}">
              </div>
              <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Search</button>
              </div>
            </div>
          </form>
          
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
                <tr>
                  <td>
                    @if($user->profile_image)
                      <img src="{{ asset('storage/admin/profile/' . $user->profile_image) }}" alt="{{ $user->name }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                    @else
                      <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                      </div>
                    @endif
                    {{ $user->name }}
                  </td>
                  <td>{{ $user->email }}</td>
                  <td>{{ $user->phone ?? '-' }}</td>
                  <td><span class="badge bg-danger">{{ ucfirst($user->role) }}</span></td>
                  <td>
                    <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'secondary' }}">
                      {{ ucfirst($user->status) }}
                    </span>
                  </td>
                  <td>{{ $user->created_at->format('m/d/Y') }}</td>
                  <td>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-info text-white" title="View">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center">No admin users found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
          
          <div class="d-flex justify-content-center">
            {{ $users->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

