@extends('admin.layouts.app')

@section('title', 'Edit FAQ')

@section('content')
<div class="pagetitle">
  <h1>Edit FAQ</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.faqs.index') }}">FAQs</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit FAQ</h5>
          
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif
          
          <form method="POST" action="{{ route('admin.faqs.update', $faq->id) }}" id="faqForm">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Question <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <textarea name="question" class="form-control" rows="3" placeholder="Enter the question" required>{{ old('question', $faq->question) }}</textarea>
                <small class="text-muted">The question that will be displayed</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Answer <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <textarea name="answer" class="form-control" rows="6" placeholder="Enter the answer" required>{{ old('answer', $faq->answer) }}</textarea>
                <small class="text-muted">The answer that will be displayed when question is clicked</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select">
                  <option value="active" {{ old('status', $faq->status) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status', $faq->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="{{ old('order', $faq->order) }}" min="0">
                <small class="text-muted">Lower numbers appear first in listing</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Update FAQ</button>
              <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

