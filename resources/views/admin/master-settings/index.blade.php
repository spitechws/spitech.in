@extends('admin.layouts.app')

@section('title', 'Master Settings')

@section('content')
<div class="pagetitle">
  <h1>Master Settings</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Settings</li>
      <li class="breadcrumb-item active">Master Settings</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Master Settings</h5>
          <p class="text-muted">Manage admin panel login page settings</p>
          
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <form method="POST" action="{{ route('admin.master-settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Admin Panel Title</label>
              <div class="col-sm-9">
                <input type="text" name="admin_panel_title" class="form-control" value="{{ $settings['admin_panel_title'] ?? 'Admin Panel' }}" placeholder="Enter admin panel title">
                <small class="text-muted">This title will appear on login page and admin panel</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Admin Login Logo</label>
              <div class="col-sm-9">
                @if(isset($settings['admin_login_logo']) && $settings['admin_login_logo'])
                  <div class="mb-2">
                    <img src="{{ asset('storage/' . $settings['admin_login_logo']) }}" alt="Login Logo" style="max-height: 80px; max-width: 200px;" class="img-thumbnail">
                  </div>
                @endif
                <input type="file" name="admin_login_logo" class="form-control" accept="image/*">
                <small class="text-muted">Recommended size: 200x80px. Max size: 2MB</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Admin Login Background</label>
              <div class="col-sm-9">
                @if(isset($settings['admin_login_bg']) && $settings['admin_login_bg'])
                  <div class="mb-2">
                    <img src="{{ asset('storage/' . $settings['admin_login_bg']) }}" alt="Login Background" style="max-height: 150px; max-width: 300px;" class="img-thumbnail">
                  </div>
                @endif
                <input type="file" name="admin_login_bg" class="form-control" accept="image/*">
                <small class="text-muted">Background image for login page. Max size: 5MB</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

