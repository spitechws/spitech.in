@extends('admin.layouts.app')

@section('title', 'View Admin User')

@section('content')
<div class="pagetitle">
  <h1>View Admin User</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Admin Users</a></li>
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
            <h5 class="card-title">User Details</h5>
            <div>
              <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
              </a>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <p><strong>Name:</strong> {{ $user->name }}</p>
              <p><strong>Email:</strong> {{ $user->email }}</p>
              <p><strong>Phone:</strong> {{ $user->phone ?? '-' }}</p>
              <p><strong>Gender:</strong> {{ $user->gender ? ucfirst($user->gender) : '-' }}</p>
              <p><strong>Date of Birth:</strong> {{ $user->date_of_birth ? $user->date_of_birth->format('m/d/Y') : '-' }}</p>
              <p><strong>Role:</strong> <span class="badge bg-danger">{{ ucfirst($user->role) }}</span></p>
              <p><strong>Status:</strong> 
                <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'secondary' }}">
                  {{ ucfirst($user->status) }}
                </span>
              </p>
            </div>
            <div class="col-md-6">
              <p><strong>Address:</strong> {{ $user->address ?? '-' }}</p>
              <p><strong>City:</strong> {{ $user->city ?? '-' }}</p>
              <p><strong>State:</strong> {{ $user->state ?? '-' }}</p>
              <p><strong>Country:</strong> {{ $user->country ?? '-' }}</p>
              <p><strong>Pincode:</strong> {{ $user->pincode ?? '-' }}</p>
              <p><strong>Created:</strong> {{ $user->created_at->format('m/d/Y') }}</p>
            </div>
          </div>
          
          @if($user->bio)
            <div class="mt-3">
              <strong>Biography:</strong>
              <p>{{ $user->bio }}</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

