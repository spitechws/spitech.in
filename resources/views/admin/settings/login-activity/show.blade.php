@extends('admin.layouts.app')

@section('title', 'Login Activity Details')

@section('content')
<div class="pagetitle">
  <h1>Login Activity Details</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.settings.login-activity.index') }}">Login Activity</a></li>
      <li class="breadcrumb-item active">Details</li>
    </ol>
  </nav>
</div>

<div class="row">
  <!-- Session Details -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Session Information</h5>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6 text-center mb-3">
            @if($activity->user->profile_image)
            <img src="{{ asset('storage/admin/profile/' . $activity->user->profile_image) }}" alt="{{ $activity->user->name }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid var(--primary-color); box-shadow: 0 4px 20px rgba(99, 102, 241, 0.3);">
            @else
            <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: 700; margin: 0 auto;">
              {{ strtoupper(substr($activity->user->name, 0, 1)) }}
            </div>
            @endif
            <h4 class="mt-3 mb-1">{{ $activity->user->name }}</h4>
            <p class="text-muted">{{ $activity->user->email }}</p>
          </div>
          
          <div class="col-md-6">
            <div class="mb-3">
              <label class="text-muted" style="font-size: 13px;">DEVICE TYPE</label>
              <div class="d-flex align-items-center mt-1">
                <i class="bi bi-laptop me-2" style="font-size: 24px; color: var(--primary-color);"></i>
                <strong style="font-size: 18px; color: var(--text-primary);">{{ $activity->device }}</strong>
              </div>
            </div>

            <div class="mb-3">
              <label class="text-muted" style="font-size: 13px;">BROWSER</label>
              <div class="mt-1">
                <span class="badge bg-primary" style="font-size: 16px; padding: 8px 16px;">{{ $activity->browser }}</span>
              </div>
            </div>

            <div class="mb-3">
              <label class="text-muted" style="font-size: 13px;">OPERATING SYSTEM</label>
              <div class="d-flex align-items-center mt-1">
                <i class="bi bi-hdd me-2" style="font-size: 20px; color: var(--secondary-color);"></i>
                <strong style="font-size: 16px; color: var(--text-primary);">{{ $activity->platform }}</strong>
              </div>
            </div>

            <div class="mb-3">
              <label class="text-muted" style="font-size: 13px;">SESSION STATUS</label>
              <div class="mt-1">
                @if(is_null($activity->logout_at))
                <span class="badge bg-success" style="font-size: 16px; padding: 8px 16px;">
                  <i class="bi bi-wifi me-1"></i>Active
                </span>
                @else
                <span class="badge bg-secondary" style="font-size: 16px; padding: 8px 16px;">
                  <i class="bi bi-box-arrow-right me-1"></i>Completed
                </span>
                @endif
              </div>
            </div>
          </div>
        </div>

        <hr>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="text-muted" style="font-size: 13px;"><i class="bi bi-geo-alt me-1"></i>LOCATION</label>
            <div class="mt-1" style="font-weight: 600; font-size: 16px;">
              {{ $activity->location }}
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <label class="text-muted" style="font-size: 13px;"><i class="bi bi-pc-display me-1"></i>IP ADDRESS</label>
            <div class="mt-1" style="font-weight: 600; font-size: 16px;">
              {{ $activity->ip_address }}
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <label class="text-muted" style="font-size: 13px;"><i class="bi bi-calendar3 me-1"></i>LOGIN TIME</label>
            <div class="mt-1" style="font-weight: 600; font-size: 16px;">
              {{ $activity->login_at->format('F d, Y h:i A') }}
            </div>
            <small class="text-muted">{{ $activity->login_at->diffForHumans() }}</small>
          </div>

          <div class="col-md-6 mb-3">
            <label class="text-muted" style="font-size: 13px;"><i class="bi bi-hourglass-split me-1"></i>SESSION DURATION</label>
            <div class="mt-1" style="font-weight: 600; font-size: 16px; color: var(--success-color);">
              @if(is_null($activity->logout_at))
              <span class="badge bg-success">Currently Active</span>
              @else
              {{ $activity->formatted_duration }}
              @endif
            </div>
          </div>

          @if($activity->logout_at)
          <div class="col-md-6 mb-3">
            <label class="text-muted" style="font-size: 13px;"><i class="bi bi-calendar-event me-1"></i>LOGOUT TIME</label>
            <div class="mt-1" style="font-weight: 600; font-size: 16px;">
              {{ $activity->logout_at->format('F d, Y h:i A') }}
            </div>
            <small class="text-muted">{{ $activity->logout_at->diffForHumans() }}</small>
          </div>
          @endif
        </div>

        <hr>

        <div class="mb-3">
          <label class="text-muted" style="font-size: 13px;"><i class="bi bi-code-slash me-1"></i>USER AGENT STRING</label>
          <div class="mt-1">
            <code style="background: var(--bg-dark); padding: 12px; border-radius: 8px; display: block; font-size: 12px; word-break: break-all;">
              {{ $activity->user_agent }}
            </code>
          </div>
        </div>
      </div>

      <div class="card-footer">
        <a href="{{ route('admin.settings.login-activity.index') }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>Back to List
        </a>
      </div>
    </div>
  </div>

  <!-- User's Other Sessions -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>User's Recent Sessions</h5>
      </div>
      <div class="card-body p-0">
        @if($otherSessions->count() > 0)
        <div class="list-group list-group-flush">
          @foreach($otherSessions as $session)
          <div class="list-group-item" style="border-left: 3px solid {{ is_null($session->logout_at) ? 'var(--success-color)' : 'var(--primary-color)' }}; margin-bottom: 8px;">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <strong style="color: var(--text-primary); font-size: 14px;">
                <i class="bi bi-laptop me-1"></i>{{ $session->device }}
              </strong>
              @if(is_null($session->logout_at))
              <span class="badge bg-success" style="font-size: 11px;">Active</span>
              @else
              <span class="badge bg-secondary" style="font-size: 11px;">Ended</span>
              @endif
            </div>
            <div style="font-size: 12px; color: var(--text-muted);">
              <div class="mb-1">
                <i class="bi bi-globe me-1"></i>{{ $session->browser }}
              </div>
              <div class="mb-1">
                <i class="bi bi-geo-alt me-1"></i>{{ $session->location }}
              </div>
              <div>
                <i class="bi bi-calendar3 me-1"></i>{{ $session->login_at->format('M d, h:i A') }}
                @if($session->logout_at)
                <br>
                <strong style="color: var(--success-color);">Duration: {{ $session->formatted_duration }}</strong>
                @endif
              </div>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <div class="empty-state py-4">
          <i class="bi bi-inbox"></i>
          <h4>No Other Sessions</h4>
          <p>This is the only recorded session</p>
        </div>
        @endif
      </div>
    </div>

    <!-- Quick Stats -->
    <div class="card mt-4">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="bi bi-graph-up me-2"></i>Quick Stats</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Total Sessions</span>
            <strong>{{ $otherSessions->count() + 1 }}</strong>
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Active Sessions</span>
            <span class="badge bg-success">{{ $otherSessions->whereNull('logout_at')->count() + (is_null($activity->logout_at) ? 1 : 0) }}</span>
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Devices Used</span>
            <strong>{{ $otherSessions->unique('device')->count() + 1 }}</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
