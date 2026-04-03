@extends('admin.layouts.app')

@section('content')
<div class="pagetitle">
    <h1>Testimonials</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Website Module</li>
            <li class="breadcrumb-item active">Testimonials</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manage Testimonials</h5>
                    <a href="{{ route('admin.testimonial.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Testimonial
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($testimonials->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="10%">Type</th>
                                        <th width="15%">Name</th>
                                        <th width="30%">Description</th>
                                        <th width="15%">Video/Image</th>
                                        <th width="10%">Status</th>
                                        <th width="10%" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($testimonials as $index => $testimonial)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if($testimonial->type === 'video')
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-youtube"></i> Video
                                                    </span>
                                                @else
                                                    <span class="badge bg-info">
                                                        <i class="bi bi-chat-quote"></i> Text
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $testimonial->name }}</strong><br>
                                                <small class="text-muted">{{ $testimonial->designation ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ Str::limit($testimonial->description, 50) }}</td>
                                            <td>
                                                @if($testimonial->type === 'video')
                                                    @if($testimonial->video_url)
                                                        <a href="{{ $testimonial->video_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-box-arrow-up-right"></i> View
                                                        </a>
                                                    @else
                                                        <span class="text-muted">No video</span>
                                                    @endif
                                                @else
                                                    @if($testimonial->image)
                                                        <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                                    @else
                                                        <span class="text-muted">No image</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                @if($testimonial->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('admin.testimonial.edit', $testimonial->id) }}" class="btn btn-outline-primary" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.testimonial.destroy', $testimonial->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h4 class="mt-3">No Testimonials Found</h4>
                            <p class="text-muted">Get started by adding your first testimonial.</p>
                            <a href="{{ route('admin.testimonial.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Add Testimonial
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
