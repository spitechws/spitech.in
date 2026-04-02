@extends('admin.layouts.app')

@section('title', 'View Blog Post')

@section('content')
<div class="pagetitle">
  <h1><i class="bi bi-journal-text me-2"></i>{{ $post->title }}</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
      <li class="breadcrumb-item active">View</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title">Blog Post Details</h5>
            <div class="btn-group">
              <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-warning text-white">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-info">
                <i class="bi bi-box-arrow-up-right"></i> View Live
              </a>
              <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
              </a>
            </div>
          </div>

          @if($post->featured_image)
          <div class="mb-4 text-center">
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="img-fluid rounded" style="max-height: 400px;">
          </div>
          @endif

          <div class="row mb-3">
            <div class="col-md-6">
              <table class="table table-borderless">
                <tr>
                  <th width="30%">Title:</th>
                  <td><strong>{{ $post->title }}</strong></td>
                </tr>
                <tr>
                  <th>Slug:</th>
                  <td><code>{{ $post->slug }}</code></td>
                </tr>
                <tr>
                  <th>Author:</th>
                  <td>{{ $post->author_name }}</td>
                </tr>
                <tr>
                  <th>Category:</th>
                  <td>
                    @if($post->category)
                      <span class="badge bg-info">{{ $post->category }}</span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <table class="table table-borderless">
                <tr>
                  <th width="30%">Status:</th>
                  <td>
                    @if($post->is_published)
                      <span class="badge bg-success">Published</span>
                    @else
                      <span class="badge bg-secondary">Draft</span>
                    @endif
                  </td>
                </tr>
                <tr>
                  <th>Published Date:</th>
                  <td>
                    @if($post->published_at)
                      {{ $post->published_at->format('M d, Y h:i A') }}
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                </tr>
                <tr>
                  <th>Views:</th>
                  <td>{{ number_format($post->view_count) }}</td>
                </tr>
                <tr>
                  <th>Created:</th>
                  <td>{{ $post->created_at->format('M d, Y h:i A') }}</td>
                </tr>
              </table>
            </div>
          </div>

          @if($post->tags && count($post->tags) > 0)
          <div class="mb-3">
            <strong>Tags:</strong>
            <div class="mt-2">
              @foreach($post->tags as $tag)
                <span class="badge bg-primary me-1 mb-1">{{ $tag }}</span>
              @endforeach
            </div>
          </div>
          @endif

          <hr>

          <div class="mb-3">
            <h5>Short Description</h5>
            <p class="text-muted">{{ $post->short_description ?? 'No short description provided.' }}</p>
          </div>

          <div class="mb-3">
            <h5>Content</h5>
            <div class="border rounded p-3 bg-light">
              {!! $post->content !!}
            </div>
          </div>

          <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Quick Stats:</strong>
            <ul class="mb-0 mt-2">
              <li>Word Count: Approximately {{ str_word_count(strip_tags($post->content)) }} words</li>
              <li>Reading Time: ~{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} minutes</li>
              <li>Last Updated: {{ $post->updated_at->diffForHumans() }}</li>
            </ul>
          </div>

          <div class="text-center mt-4">
            <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-primary">
              <i class="bi bi-pencil me-2"></i>Edit Post
            </a>
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-success">
              <i class="bi bi-box-arrow-up-right me-2"></i>View on Website
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
