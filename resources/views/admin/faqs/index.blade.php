@extends('admin.layouts.app')

@section('title', 'FAQs')

@section('content')
<div class="pagetitle">
  <h1>FAQs</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">FAQs</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage FAQs</h5>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add FAQ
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
                  <th>Question</th>
                  <th>Answer</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($faqs as $faq)
                  <tr>
                    <td>{{ $faq->order }}</td>
                    <td><strong>{{ Str::limit($faq->question, 60) }}</strong></td>
                    <td>{{ Str::limit($faq->answer, 80) }}</td>
                    <td>
                      <span class="badge bg-{{ $faq->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($faq->status) }}
                      </span>
                    </td>
                    <td>{{ $faq->created_at->format('M d, Y') }}</td>
                    <td>
                      <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this FAQ?');">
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
                    <td colspan="6" class="text-center">No FAQs found. <a href="{{ route('admin.faqs.create') }}">Create your first FAQ</a></td>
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

