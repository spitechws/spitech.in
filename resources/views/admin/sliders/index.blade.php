@extends('admin.layouts.app')

@section('title', 'Sliders')

@section('content')
<div class="pagetitle">
  <h1>Sliders</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Website Features</li>
      <li class="breadcrumb-item active">Sliders</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Sliders</h5>
            <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Slider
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
                <th>Type</th>
                <th>Preview</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($sliders as $slider)
                <tr>
                  <td>{{ $slider->order }}</td>
                  <td>
                    <span class="badge bg-{{ $slider->type == 'image' ? 'primary' : ($slider->type == 'video' ? 'info' : 'danger') }}">
                      {{ ucfirst($slider->type) }}
                    </span>
                  </td>
                  <td>
                    @if($slider->type == 'image' && $slider->image)
                      <img src="{{ asset('storage/' . $slider->image) }}" alt="Slider" style="width: 100px; height: 60px; object-fit: cover;" class="rounded">
                    @elseif($slider->type == 'video' && $slider->video)
                      <video src="{{ asset('storage/' . $slider->video) }}" style="width: 100px; height: 60px; object-fit: cover;" class="rounded" controls></video>
                    @elseif($slider->type == 'youtube' && $slider->youtube_url)
                      <div class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 60px;">
                        <i class="bi bi-youtube"></i>
                      </div>
                    @else
                      <span class="text-muted">No preview</span>
                    @endif
                  </td>
                  <td>{{ $slider->title ?? '-' }}</td>
                  <td>
                    <span class="badge bg-{{ $slider->status == 'active' ? 'success' : 'secondary' }}">
                      {{ ucfirst($slider->status) }}
                    </span>
                  </td>
                  <td>
                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this slider?');">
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
                  <td colspan="6" class="text-center">No sliders found. <a href="{{ route('admin.sliders.create') }}">Create your first slider</a></td>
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

