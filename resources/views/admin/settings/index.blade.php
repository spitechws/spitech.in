@extends('admin.layouts.app')

@section('title', 'General Settings')

@section('content')
<div class="pagetitle">
  <h1>General Settings</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Settings</li>
      <li class="breadcrumb-item active">General Settings</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Manage application-wide settings</h5>
          
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Website Name</label>
              <div class="col-sm-9">
                <input type="text" name="website_name" class="form-control" value="{{ $settings['website_name'] ?? '' }}" required>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Website Tagline</label>
              <div class="col-sm-9">
                <input type="text" name="website_tagline" class="form-control" value="{{ $settings['website_tagline'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Copyright Text</label>
              <div class="col-sm-9">
                <input type="text" name="copyright_text" class="form-control" value="{{ $settings['copyright_text'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Logo</label>
              <div class="col-sm-9">
                @if(isset($settings['logo']) && $settings['logo'])
                  <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="mb-2" style="max-height: 60px;">
                @endif
                <input type="file" name="logo" class="form-control" accept="image/*">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Favicon</label>
              <div class="col-sm-9">
                @if(isset($settings['favicon']) && $settings['favicon'])
                  <img src="{{ asset('storage/' . $settings['favicon']) }}" alt="Favicon" class="mb-2" style="max-height: 32px;">
                @endif
                <input type="file" name="favicon" class="form-control" accept="image/*">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Maintenance Mode</label>
              <div class="col-sm-9">
                <select name="maintenance_mode" class="form-select">
                  <option value="0" {{ ($settings['maintenance_mode'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                  <option value="1" {{ ($settings['maintenance_mode'] ?? '0') == '1' ? 'selected' : '' }}>Enabled</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Debug Mode</label>
              <div class="col-sm-9">
                <select name="debug_mode" class="form-select">
                  <option value="0" {{ ($settings['debug_mode'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                  <option value="1" {{ ($settings['debug_mode'] ?? '0') == '1' ? 'selected' : '' }}>Enabled</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Session Timeout (minutes)</label>
              <div class="col-sm-9">
                <input type="number" name="session_timeout" class="form-control" value="{{ $settings['session_timeout'] ?? '120' }}" min="1">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Maximum File Size (KB)</label>
              <div class="col-sm-9">
                <input type="number" name="max_file_size" class="form-control" value="{{ $settings['max_file_size'] ?? '2048' }}" min="1">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Contact Email</label>
              <div class="col-sm-9">
                <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Alternate Email</label>
              <div class="col-sm-9">
                <input type="email" name="contact_email_alt" class="form-control" value="{{ $settings['contact_email_alt'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Contact Phone</label>
              <div class="col-sm-9">
                <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Alternate Phone</label>
              <div class="col-sm-9">
                <input type="text" name="contact_phone_alt" class="form-control" value="{{ $settings['contact_phone_alt'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">WhatsApp Number</label>
              <div class="col-sm-9">
                <input type="text" name="whatsapp_number" class="form-control" value="{{ $settings['whatsapp_number'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Contact Address</label>
              <div class="col-sm-9">
                <textarea name="contact_address" class="form-control" rows="3">{{ $settings['contact_address'] ?? '' }}</textarea>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Facebook URL</label>
              <div class="col-sm-9">
                <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Instagram URL</label>
              <div class="col-sm-9">
                <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">YouTube URL</label>
              <div class="col-sm-9">
                <input type="url" name="youtube_url" class="form-control" value="{{ $settings['youtube_url'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">LinkedIn URL</label>
              <div class="col-sm-9">
                <input type="url" name="linkedin_url" class="form-control" value="{{ $settings['linkedin_url'] ?? '' }}">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Twitter URL</label>
              <div class="col-sm-9">
                <input type="url" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] ?? '' }}">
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

