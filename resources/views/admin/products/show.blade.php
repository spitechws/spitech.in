@extends('admin.layouts.app')

@section('title', 'View Product')

@section('content')
<div class="pagetitle">
  <h1>View Product</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
      <li class="breadcrumb-item active">{{ $product->name }}</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Product Details</h5>
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Product Name</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->name }}</p>
            </div>
          </div>
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Slug</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->slug }}</p>
            </div>
          </div>
          
          @if($product->category)
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Category</label>
            <div class="col-sm-9">
              <p class="form-control-static">
                <span class="badge bg-primary">{{ $product->category->name }}</span>
              </p>
            </div>
          </div>
          @endif
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Short Description</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->short_description ?? 'N/A' }}</p>
            </div>
          </div>
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Full Description</label>
            <div class="col-sm-9">
              <div class="border rounded p-3 bg-light">
                {!! $product->description ?? '<em class="text-muted">No description available</em>' !!}
              </div>
            </div>
          </div>
          
          @if($product->features && is_array($product->features) && count($product->features) > 0)
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Features</label>
            <div class="col-sm-9">
              <ul class="list-group">
                @foreach($product->features as $feature)
                  <li class="list-group-item">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>{{ $feature }}
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
          @endif
          
          @if($product->whatsapp_number)
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">WhatsApp Number</label>
            <div class="col-sm-9">
              <p class="form-control-static">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->whatsapp_number) }}" target="_blank">
                  <i class="bi bi-whatsapp text-success"></i> {{ $product->whatsapp_number }}
                </a>
              </p>
            </div>
          </div>
          @endif
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Product Image</label>
            <div class="col-sm-9">
              @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-width: 400px;">
              @else
                <div class="border rounded p-5 text-center bg-light" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                  <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
                  <p class="text-muted mt-2 mb-0">No image uploaded</p>
                </div>
              @endif
            </div>
          </div>
          
          @if($product->meta_keywords)
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Meta Keywords</label>
            <div class="col-sm-9">
              <p class="form-control-static">
                <span class="badge bg-info text-dark">{{ $product->meta_keywords }}</span>
              </p>
            </div>
          </div>
          @endif
          
          @if($product->meta_description)
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Meta Description</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->meta_description }}</p>
            </div>
          </div>
          @endif
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Status</label>
            <div class="col-sm-9">
              <p class="form-control-static">
                @if($product->status == 'active')
                  <span class="badge bg-success">Active</span>
                @else
                  <span class="badge bg-danger">Inactive</span>
                @endif
              </p>
            </div>
          </div>
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Order</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->order ?? '0' }}</p>
            </div>
          </div>
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Created At</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->created_at->format('d M Y, h:i A') }}</p>
            </div>
          </div>
          
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label fw-bold">Last Updated</label>
            <div class="col-sm-9">
              <p class="form-control-static">{{ $product->updated_at->format('d M Y, h:i A') }}</p>
            </div>
          </div>
          
          <div class="text-center mt-4">
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
              <i class="bi bi-pencil-square"></i> Edit Product
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
              <i class="bi bi-arrow-left"></i> Back to List
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
