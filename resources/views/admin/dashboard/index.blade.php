@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="pagetitle">
  <h1>Dashboard</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Dashboard</li>
    </ol>
  </nav>
</div>

@php
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\Partner;
use App\Models\User;

$totalMessages = ContactMessage::count();
$newMessages = ContactMessage::where('is_read', false)->count();
$totalServices = Service::count();
$totalPartners = Partner::count();
$totalAdmins = User::count();
@endphp

<!-- Stats Cards Row -->
<div class="row">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card primary">
      <div class="card-icon">
        <i class="bi bi-envelope-paper"></i>
      </div>
      <h6>Total Messages</h6>
      <h3>{{ $totalMessages }}</h3>
      <p><span class="{{ $newMessages > 0 ? 'positive' : '' }}">{{ $newMessages }} new</span> unread messages</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card success">
      <div class="card-icon">
        <i class="bi bi-briefcase"></i>
      </div>
      <h6>Services</h6>
      <h3>{{ $totalServices }}</h3>
      <p>Active services listed</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card warning">
      <div class="card-icon">
        <i class="bi bi-people"></i>
      </div>
      <h6>Partners</h6>
      <h3>{{ $totalPartners }}</h3>
      <p>Partner companies</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card danger">
      <div class="card-icon">
        <i class="bi bi-shield-check"></i>
      </div>
      <h6>Admin Users</h6>
      <h3>{{ $totalAdmins }}</h3>
      <p>System administrators</p>
    </div>
  </div>
</div>

<!-- Main Content Row -->
<div class="row">
  <!-- Recent Messages -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="bi bi-envelope me-2"></i>Recent Contact Messages</h5>
        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-primary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Service</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse(App\Models\ContactMessage::latest()->take(5)->get() as $message)
              <tr class="{{ !$message->is_read ? 'table-active' : '' }}">
                <td><strong>{{ $message->name }}</strong></td>
                <td>{{ $message->email }}</td>
                <td>{{ $message->service ?? 'General' }}</td>
                <td>{{ $message->created_at->diffForHumans() }}</td>
                <td>
                  @if($message->is_read)
                    <span class="badge bg-secondary">Read</span>
                  @else
                    <span class="badge bg-warning">New</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.contact-messages.show', $message) }}" class="btn btn-sm btn-info">
                    <i class="bi bi-eye"></i>
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center py-4">
                  <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>No Messages Yet</h4>
                    <p>Contact messages will appear here</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="bi bi-lightning-charge me-2"></i>Quick Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          @can('create-services')
          <a href="{{ route('admin.services.create') }}" class="btn btn-outline-primary text-start quick-action-btn">
            <i class="bi bi-plus-circle me-2"></i>Add New Service
          </a>
          @endcan
          @can('create-partners')
          <a href="{{ route('admin.partners.create') }}" class="btn btn-outline-primary text-start quick-action-btn">
            <i class="bi bi-plus-circle me-2"></i>Add New Partner
          </a>
          @endcan
          @can('create-sliders')
          <a href="{{ route('admin.sliders.create') }}" class="btn btn-outline-primary text-start quick-action-btn">
            <i class="bi bi-plus-circle me-2"></i>Add Home Slider
          </a>
          @endcan
          <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-primary text-start quick-action-btn">
            <i class="bi bi-gear me-2"></i>Website Settings
          </a>
        </div>
      </div>
    </div>

    <!-- System Status -->
    <div class="card mt-4">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="bi bi-activity me-2"></i>System Status</h5>
      </div>
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <span class="status-dot online"></span>
          <span>Website Online</span>
        </div>
        <div class="d-flex align-items-center mb-3">
          <span class="status-dot online"></span>
          <span>Database Connected</span>
        </div>
        <div class="d-flex align-items-center">
          <span class="status-dot online"></span>
          <span>Admin Panel Active</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

