@extends('admin.layouts.app')

@section('title', 'Login Activity')

@section('content')
<div class="pagetitle">
  <h1>Login Activity</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></li>
      <li class="breadcrumb-item active">Login Activity</li>
    </ol>
  </nav>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card primary">
      <div class="card-icon">
        <i class="bi bi-clock-history"></i>
      </div>
      <h6>Total Sessions</h6>
      <h3>{{ $stats['total_sessions'] }}</h3>
      <p>All login sessions</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card success">
      <div class="card-icon">
        <i class="bi bi-wifi"></i>
      </div>
      <h6>Active Sessions</h6>
      <h3>{{ $stats['active_sessions'] }}</h3>
      <p>Currently online</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card warning">
      <div class="card-icon">
        <i class="bi bi-box-arrow-right"></i>
      </div>
      <h6>Completed Sessions</h6>
      <h3>{{ $stats['completed_sessions'] }}</h3>
      <p>Logged out sessions</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card info">
      <div class="card-icon">
        <i class="bi bi-laptop"></i>
      </div>
      <h6>Unique Devices</h6>
      <h3>{{ $stats['unique_devices'] }}</h3>
      <p>Different devices used</p>
    </div>
  </div>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="card-title mb-0"><i class="bi bi-funnel me-2"></i>Filters</h5>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('admin.settings.login-activity.index') }}" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Search Admin</label>
        <input type="text" name="search" class="form-control" placeholder="Name or email" value="{{ request('search') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">Device</label>
        <select name="device" class="form-select">
          <option value="">All Devices</option>
          <option value="Desktop" {{ request('device') == 'Desktop' ? 'selected' : '' }}>Desktop</option>
          <option value="Mobile" {{ request('device') == 'Mobile' ? 'selected' : '' }}>Mobile</option>
          <option value="Tablet" {{ request('device') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">From Date</label>
        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">To Date</label>
        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
          <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-search"></i>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Login Activities Table -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0"><i class="bi bi-people me-2"></i>All Login Activities</h5>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Admin</th>
            <th>Device</th>
            <th>Browser</th>
            <th>Platform</th>
            <th>Location</th>
            <th>Login Time</th>
            <th>Duration</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($activities as $activity)
          <tr class="{{ is_null($activity->logout_at) ? 'table-active' : '' }}">
            <td>
              <div class="d-flex align-items-center">
                @if($activity->user->profile_image)
                <img src="{{ asset('storage/admin/profile/' . $activity->user->profile_image) }}" alt="{{ $activity->user->name }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid var(--primary-color);">
                @else
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; margin-right: 10px;">
                  {{ strtoupper(substr($activity->user->name, 0, 1)) }}
                </div>
                @endif
                <div>
                  <strong style="color: var(--text-primary);">{{ $activity->user->name }}</strong>
                  <br>
                  <small style="color: var(--text-muted);">{{ $activity->user->email }}</small>
                </div>
              </div>
            </td>
            <td>
              <span style="font-weight: 600;">
                <i class="bi bi-laptop me-1"></i>{{ $activity->device }}
              </span>
            </td>
            <td>
              <span class="badge bg-primary">{{ $activity->browser }}</span>
            </td>
            <td>{{ $activity->platform }}</td>
            <td>
              <i class="bi bi-geo-alt me-1"></i>{{ $activity->location }}
              <br>
              <small style="color: var(--text-muted);">{{ $activity->ip_address }}</small>
            </td>
            <td>
              <div style="font-weight: 600;">{{ $activity->login_at->format('M d, h:i A') }}</div>
              <small style="color: var(--text-muted);">{{ $activity->login_at->diffForHumans() }}</small>
            </td>
            <td>
              @if(is_null($activity->logout_at))
              <span class="badge bg-success">Active</span>
              @else
              <strong style="color: var(--success-color);">{{ $activity->formatted_duration }}</strong>
              @endif
            </td>
            <td>
              @if(is_null($activity->logout_at))
              <span class="badge bg-success">
                <i class="bi bi-wifi me-1"></i>Online
              </span>
              @else
              <span class="badge bg-secondary">
                <i class="bi bi-box-arrow-right me-1"></i>Logged Out
              </span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.settings.login-activity.show', $activity) }}" class="btn btn-sm btn-info">
                <i class="bi bi-eye"></i> Details
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-5">
              <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4>No Activity Yet</h4>
                <p>Admin login activities will appear here</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($activities->hasPages())
  <div class="card-footer">
    {{ $activities->links() }}
  </div>
  @endif
</div>
@endsection
