@extends('admin.layouts.app')

@section('title', 'Blog Management')

@section('content')
<div class="pagetitle">
  <h1><i class="bi bi-journal-text me-2"></i>Blog Posts</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Blog Posts</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title">Manage Blog Posts</h5>
            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add New Post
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
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Featured Image</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Author</th>
                  <th>Status</th>
                  <th>Views</th>
                  <th>Published</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($posts as $post)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                      @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                      @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 40px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      @endif
                    </td>
                    <td>
                      <strong>{{ Str::limit($post->title, 50) }}</strong>
                      <br>
                      <small class="text-muted">Slug: {{ $post->slug }}</small>
                    </td>
                    <td>
                      @if($post->category)
                        <span class="badge bg-info">{{ $post->category }}</span>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>{{ $post->author_name }}</td>
                    <td>
                      @if($post->is_published)
                        <span class="badge bg-success">Published</span>
                      @else
                        <span class="badge bg-secondary">Draft</span>
                      @endif
                    </td>
                    <td>{{ number_format($post->view_count) }}</td>
                    <td>
                      @if($post->published_at)
                        {{ $post->published_at->format('M d, Y') }}
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.blog.show', $post->id) }}" class="btn btn-info" title="View">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-warning text-white" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="9" class="text-center py-4">
                      <i class="bi bi-inbox display-4 text-muted"></i>
                      <p class="mt-3">No blog posts found.</p>
                      <a href="{{ route('admin.blog.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Create Your First Post
                      </a>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if($posts->hasPages())
            <div class="mt-3">
              {{ $posts->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
