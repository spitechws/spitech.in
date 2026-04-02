@extends('admin.layouts.app')

@section('title', 'Pages')

@section('content')
<div class="pagetitle">
  <h1>Pages</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Website Features</li>
      <li class="breadcrumb-item active">Pages</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Pages</h5>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Page
            </a>
          </div>
          
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Order</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Image</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pages as $page)
                <tr>
                  <td>{{ $page->order }}</td>
                  <td><strong>{{ $page->title }}</strong></td>
                  <td><code>{{ $page->slug }}</code></td>
                  <td>
                    @if($page->image)
                      <img src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->title }}" style="width: 60px; height: 40px; object-fit: cover;" class="rounded">
                    @else
                      <span class="text-muted">No image</span>
                    @endif
                  </td>
                  <td>
                    <span class="badge bg-{{ $page->status == 'active' ? 'success' : 'secondary' }}">
                      {{ ucfirst($page->status) }}
                    </span>
                  </td>
                  <td>{{ $page->created_at->format('M d, Y') }}</td>
                  <td>
                    <a href="{{ route('admin.pages.show', $page->id) }}" class="btn btn-sm btn-info text-white" title="View">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this page?');">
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
                  <td colspan="7" class="text-center">No pages found. <a href="{{ route('admin.pages.create') }}">Create your first page</a></td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

