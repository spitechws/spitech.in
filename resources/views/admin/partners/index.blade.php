@extends('admin.layouts.app')

@section('title', 'Partners / Portals')

@section('content')
<div class="pagetitle">
  <h1>Partners / Portals</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Partners</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Partners / Portals</h5>
            <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Partner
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
          
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Order</th>
                  <th>Logo</th>
                  <th>Name</th>
                  <th>Portal URL</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($partners as $partner)
                  <tr>
                    <td>{{ $partner->order }}</td>
                    <td>
                      @if($partner->logo)
                        <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" style="width: 60px; height: 60px; object-fit: contain; background: #f8f9fa; padding: 5px; border-radius: 4px;">
                      @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      @endif
                    </td>
                    <td><strong>{{ $partner->name }}</strong></td>
                    <td>
                      @if($partner->portal_url)
                        <a href="{{ $partner->portal_url }}" target="_blank" class="text-primary">
                          <i class="bi bi-link-45deg"></i> {{ Str::limit($partner->portal_url, 30) }}
                        </a>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-{{ $partner->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($partner->status) }}
                      </span>
                    </td>
                    <td>{{ $partner->created_at->format('M d, Y') }}</td>
                    <td>
                      <a href="{{ route('admin.partners.edit', $partner->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this partner?');">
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
                    <td colspan="7" class="text-center">No partners found. <a href="{{ route('admin.partners.create') }}">Create your first partner</a></td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

