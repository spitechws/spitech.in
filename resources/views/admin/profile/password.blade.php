@extends('admin.layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="pagetitle">
  <h1>Change Password</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Profile</li>
      <li class="breadcrumb-item active">Change Password</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section profile">
  <div class="row">
    <div class="col-xl-8">
      <div class="card">
        <div class="card-body pt-3">
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
          
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          
          <h5 class="card-title">Change Password</h5>
          
          <form method="POST" action="{{ route('admin.profile.password.update') }}">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
              <div class="col-md-8 col-lg-9">
                <input name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" required>
                @error('current_password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="password" class="col-md-4 col-lg-3 col-form-label">New Password</label>
              <div class="col-md-8 col-lg-9">
                <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="password" required>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="password_confirmation" class="col-md-4 col-lg-3 col-form-label">Confirm New Password</label>
              <div class="col-md-8 col-lg-9">
                <input name="password_confirmation" type="password" class="form-control" id="password_confirmation" required>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Change Password</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

