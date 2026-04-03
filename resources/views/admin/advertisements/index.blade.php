@extends('admin.layouts.app')

@section('title', 'Advertisements')

@section('content')
<div class="pagetitle">
  <h1>Advertisements</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Advertisements</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Advertisements</h5>
            <a href="{{ route('admin.advertisements.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Advertisement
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
                  <th>Image</th>
                  <th>Name</th>
                  <th>Heading</th>
                  <th>Link</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($advertisements as $advertisement)
                  <tr>
                    <td>{{ $advertisement->order }}</td>
                    <td>
                      @if($advertisement->image)
                        <img src="{{ asset('storage/' . $advertisement->image) }}" alt="{{ $advertisement->name }}" style="width: 100px; height: 80px; object-fit: cover; border-radius: 4px;">
                      @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 100px; height: 80px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      @endif
                    </td>
                    <td><strong>{{ $advertisement->name }}</strong></td>
                    <td>{{ $advertisement->heading ?? '-' }}</td>
                    <td>
                      @if($advertisement->link)
                        <a href="{{ $advertisement->link }}" target="_blank" class="text-primary">
                          <i class="bi bi-link-45deg"></i> Visit
                        </a>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-{{ $advertisement->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($advertisement->status) }}
                      </span>
                    </td>
                    <td>{{ $advertisement->created_at->format('M d, Y') }}</td>
                    <td>
                      <a href="{{ route('admin.advertisements.edit', $advertisement->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <a href="{{ route('admin.advertisements.duplicate', $advertisement->id) }}" class="btn btn-sm btn-info text-white" title="Duplicate/Copy" onclick="return confirm('Are you sure you want to duplicate this advertisement?');">
                        <i class="bi bi-files"></i>
                      </a>
                      <form action="{{ route('admin.advertisements.destroy', $advertisement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this advertisement?');">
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
                    <td colspan="8" class="text-center">No advertisements found. <a href="{{ route('admin.advertisements.create') }}">Create your first advertisement</a></td>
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

