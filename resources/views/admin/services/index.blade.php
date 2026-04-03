@extends('admin.layouts.app')

@section('title', 'Services')

@section('content')
<div class="pagetitle">
  <h1>Services Management</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Services</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <!-- Tabs Navigation -->
          <ul class="nav nav-tabs" id="servicesTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="all-services-tab" data-bs-toggle="tab" data-bs-target="#all-services" type="button" role="tab">
                <i class="bi bi-list-ul"></i> All Services
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">
                <i class="bi bi-folder"></i> Service Categories
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="enquiries-tab" data-bs-toggle="tab" data-bs-target="#enquiries" type="button" role="tab">
                <i class="bi bi-headset"></i> Service Enquiries
                @php
                  $unreadEnquiries = \App\Models\ServiceEnquiry::where('is_read', false)->count();
                @endphp
                @if($unreadEnquiries > 0)
                  <span class="badge bg-danger ms-1">{{ $unreadEnquiries }}</span>
                @endif
              </button>
            </li>
          </ul>

          <!-- Tabs Content -->
          <div class="tab-content mt-3" id="servicesTabsContent">
            <!-- All Services Tab -->
            <div class="tab-pane fade show active" id="all-services" role="tabpanel">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Manage Services</h5>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                  <i class="bi bi-plus-circle"></i> Add New Service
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
              
              <!-- Search Box -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="serviceSearch" placeholder="Search by service name, slug, or description...">
                  </div>
                </div>
                <div class="col-md-6 text-end">
                  <span class="text-muted" id="searchResults">Showing all services</span>
                </div>
              </div>
              
              <div class="table-responsive">
                <table class="table table-striped" id="servicesTable">
                  <thead>
                    <tr>
                      <th>Order</th>
                      <th>Image</th>
                      <th>Name</th>
                      <th>Slug</th>
                      <th>WhatsApp</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($services as $service)
                  <tr>
                    <td>{{ $service->order }}</td>
                    <td>
                      @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                      @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      @endif
                    </td>
                    <td><strong>{{ $service->name }}</strong></td>
                    <td><code>{{ $service->slug }}</code></td>
                    <td>
                      @if($service->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $service->whatsapp_number) }}" target="_blank" class="text-success">
                          <i class="bi bi-whatsapp"></i> {{ $service->whatsapp_number }}
                        </a>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-{{ $service->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($service->status) }}
                      </span>
                    </td>
                    <td>{{ $service->created_at->format('M d, Y') }}</td>
                    <td>
                      <a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-sm btn-info text-white" title="View">
                        <i class="bi bi-eye"></i>
                      </a>
                      <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this service?');">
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
                    <td colspan="8" class="text-center">No services found. <a href="{{ route('admin.services.create') }}">Create your first service</a></td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Service Categories Tab -->
      <div class="tab-pane fade" id="categories" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Service Categories</h5>
          <a href="{{ route('admin.service-categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Category
          </a>
        </div>

        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        <!-- Category Search -->
        <div class="row mb-3">
          <div class="col-md-6">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" class="form-control" id="categorySearch" placeholder="Search categories...">
            </div>
          </div>
          <div class="col-md-6 text-end">
            <span class="text-muted" id="categoryResults">Showing all categories</span>
          </div>
        </div>

        <div class="accordion" id="categoriesAccordion">
          @php
            $parentCategories = \App\Models\ServiceCategory::whereNull('parent_id')
              ->where('is_parent', true)
              ->orderBy('order')
              ->get();
          @endphp

          @foreach($parentCategories as $index => $parent)
            <div class="accordion-item category-item">
              <div class="d-flex align-items-center justify-content-between p-2 border-bottom">
                <div class="d-flex align-items-center flex-grow-1">
                  @if($parent->icon_class)
                    <i class="{{ $parent->icon_class }} fs-5 me-3"></i>
                  @endif
                  <div>
                    <strong class="fs-6">{{ $parent->name }}</strong>
                    <span class="badge bg-primary ms-2">{{ $parent->children->count() }} children</span>
                  </div>
                </div>
                <div class="btn-group" role="group">
                  <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $parent->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                    <i class="bi bi-chevron-down"></i>
                  </button>
                  <a href="{{ route('admin.service-categories.edit', $parent->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Parent Category">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="{{ route('admin.service-categories.destroy', $parent->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this parent category? This will also delete all child categories and their services.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Parent Category">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </div>
              <div id="collapse{{ $parent->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#categoriesAccordion">
                <div class="accordion-body">
                  <div class="row g-3">
                    @forelse($parent->children as $child)
                      <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-1">
                          <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                              <div>
                                @if($child->icon_class)
                                  <i class="{{ $child->icon_class }} text-primary fs-5 me-2"></i>
                                @endif
                                <h6 class="card-title mb-1">{{ $child->name }}</h6>
                                <small class="text-muted">{{ $child->services->count() }} services</small>
                              </div>
                              <div class="btn-group">
                                <a href="{{ route('admin.service-categories.edit', $child->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                  <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('admin.services.create', ['category_id' => $child->id]) }}" class="btn btn-sm btn-outline-success" title="Add Service">
                                  <i class="bi bi-plus-circle"></i>
                                </a>
                                <form action="{{ route('admin.service-categories.destroy', $child->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category? This will also delete all child categories.');">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                  </button>
                                </form>
                              </div>
                            </div>
                            @if($child->description)
                              <p class="card-text mt-2 text-muted small">{{ Str::limit($child->description, 80) }}</p>
                            @endif
                          </div>
                        </div>
                      </div>
                    @empty
                      <div class="col-12">
                        <p class="text-muted mb-0">No child categories under {{ $parent->name }}</p>
                      </div>
                    @endforelse
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Service Enquiries Tab -->
  <div class="tab-pane fade" id="enquiries" role="tabpanel">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-headset me-2"></i>Service Enquiries</h5>
        
        @php
          $enquiries = \App\Models\ServiceEnquiry::orderBy('created_at', 'desc')->limit(50)->get();
        @endphp
        
        @if($enquiries->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Service</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($enquiries as $enquiry)
                  <tr style="{{ !$enquiry->is_read ? 'background: rgba(13, 110, 253, 0.05);' : '' }}">
                    <td><strong>#{{ $enquiry->id }}</strong></td>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="avatar-initials me-2" style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                          {{ strtoupper(substr($enquiry->name, 0, 1)) }}
                        </div>
                        <strong>{{ $enquiry->name }}</strong>
                      </div>
                    </td>
                    <td>
                      <a href="mailto:{{ $enquiry->email }}" class="text-decoration-none">{{ $enquiry->email }}</a>
                    </td>
                    <td>
                      <a href="tel:{{ $enquiry->phone }}" class="text-decoration-none">{{ $enquiry->phone }}</a>
                    </td>
                    <td>
                      @if($enquiry->service_name)
                        <span class="badge bg-info">{{ $enquiry->service_name }}</span>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>{{ $enquiry->created_at->format('M d, Y h:i A') }}</td>
                    <td>
                      @if($enquiry->is_read)
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Read</span>
                      @else
                        <span class="badge bg-warning"><i class="bi bi-envelope me-1"></i>New</span>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('admin.service-enquiry.show', $enquiry->id) }}" class="btn btn-primary" title="View">
                          <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.service-enquiry.destroy', $enquiry->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger" title="Delete">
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
          
          <div class="text-center mt-3">
            <a href="{{ route('admin.service-enquiry.index') }}" class="btn btn-primary">
              <i class="bi bi-inbox me-2"></i>View All Enquiries
            </a>
          </div>
        @else
          <div class="text-center py-5">
            <i class="bi bi-inbox fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No enquiries yet</h5>
            <p class="text-muted">When users submit service enquiries from the website, they'll appear here.</p>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>
</section>
@endsection

@section('scripts')
<script>
  // Service Search Functionality - Instant Client-Side Search
  document.addEventListener('DOMContentLoaded', function() {
    // Services Tab Search
    const serviceSearchInput = document.getElementById('serviceSearch');
    const servicesTable = document.getElementById('servicesTable');
    const serviceResults = document.getElementById('searchResults');
    
    if (serviceSearchInput && servicesTable && serviceResults) {
      serviceSearchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        const rows = servicesTable.querySelectorAll('tbody tr');
        let visibleCount = 0;
        
        // Use requestAnimationFrame for smooth performance
        requestAnimationFrame(() => {
          rows.forEach(row => {
            const nameCell = row.querySelector('td:nth-child(3)');
            const slugCell = row.querySelector('td:nth-child(4)');
            
            if (!nameCell) return;
            
            const name = nameCell.textContent.toLowerCase();
            const slug = slugCell ? slugCell.textContent.toLowerCase() : '';
            
            // Quick search in name and slug
            const matchesSearch = name.includes(searchTerm) || slug.includes(searchTerm);
            
            row.style.display = matchesSearch ? '' : 'none';
            if (matchesSearch) visibleCount++;
          });
          
          // Update results count instantly
          serviceResults.textContent = searchTerm === '' 
            ? `Showing all ${rows.length} services`
            : `Found ${visibleCount} of ${rows.length} services`;
        });
      }, { passive: true });
    }

    // Categories Tab Search
    const categorySearchInput = document.getElementById('categorySearch');
    const categoriesAccordion = document.getElementById('categoriesAccordion');
    const categoryResults = document.getElementById('categoryResults');
    
    if (categorySearchInput && categoriesAccordion && categoryResults) {
      categorySearchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        const categoryItems = categoriesAccordion.querySelectorAll('.category-item');
        let visibleCount = 0;
        
        requestAnimationFrame(() => {
          categoryItems.forEach(item => {
            const header = item.querySelector('.d-flex.align-items-center');
            if (!header) return;
            
            const parentName = header.textContent.toLowerCase();
            const childCards = item.querySelectorAll('.card-body');
            let hasMatchingChild = false;
            
            // Check child categories
            childCards.forEach(card => {
              const title = card.querySelector('h6');
              if (title && title.textContent.toLowerCase().includes(searchTerm)) {
                hasMatchingChild = true;
              }
            });
            
            const matchesParent = parentName.includes(searchTerm);
            
            if (matchesParent || hasMatchingChild || searchTerm === '') {
              item.style.display = '';
              visibleCount++;
              
              // Auto-expand matching parents
              if (searchTerm !== '' && matchesParent) {
                const collapse = item.querySelector('.accordion-collapse');
                if (collapse && !collapse.classList.contains('show')) {
                  new bootstrap.Collapse(collapse, { toggle: false }).show();
                }
              }
            } else {
              item.style.display = 'none';
            }
          });
          
          categoryResults.textContent = searchTerm === ''
            ? `Showing all ${categoryItems.length} categories`
            : `Found ${visibleCount} of ${categoryItems.length} categories`;
        });
      }, { passive: true });
    }
  });
</script>
@endsection
