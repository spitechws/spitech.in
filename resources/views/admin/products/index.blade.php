@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
<div class="pagetitle">
  <h1>Products Management</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Products</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <!-- Tabs Navigation -->
          <ul class="nav nav-tabs" id="ProductsTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="all-Products-tab" data-bs-toggle="tab" data-bs-target="#all-Products" type="button" role="tab">
                <i class="bi bi-list-ul"></i> All Products
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">
                <i class="bi bi-folder"></i> Product Categories
              </button>
            </li>
          </ul>

          <!-- Tabs Content -->
          <div class="tab-content mt-3" id="ProductsTabsContent">
            <!-- All Products Tab -->
            <div class="tab-pane fade show active" id="all-Products" role="tabpanel">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Manage Products</h5>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                  <i class="bi bi-plus-circle"></i> Add New Product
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
                    <input type="text" class="form-control" id="ProductSearch" placeholder="Search by Product name, slug, or description...">
                  </div>
                </div>
                <div class="col-md-6 text-end">
                  <span class="text-muted" id="searchResults">Showing all Products</span>
                </div>
              </div>
              
              <div class="table-responsive">
                <table class="table table-striped" id="ProductsTable">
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
                @forelse($products as $product)
                  <tr>
                    <td>{{ $product->order }}</td>
                    <td>
                      @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                      @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      @endif
                    </td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td><code>{{ $product->slug }}</code></td>
                    <td>
                      @if($product->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->whatsapp_number) }}" target="_blank" class="text-success">
                          <i class="bi bi-whatsapp"></i> {{ $product->whatsapp_number }}
                        </a>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($product->status) }}
                      </span>
                    </td>
                    <td>{{ $product->created_at->format('M d, Y') }}</td>
                    <td>
                      <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-sm btn-info text-white" title="View">
                        <i class="bi bi-eye"></i>
                      </a>
                      <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this Product?');">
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
                    <td colspan="8" class="text-center">No Products found. <a href="{{ route('admin.products.create') }}">Create your first Product</a></td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Product Categories Tab -->
      <div class="tab-pane fade" id="categories" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Product Categories</h5>
          <a href="{{ route('admin.product-categories.create') }}" class="btn btn-primary">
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
                  <a href="{{ route('admin.product-categories.edit', $parent->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Parent Category">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="{{ route('admin.product-categories.destroy', $parent->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this parent category? This will also delete all child categories and their Products.');">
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
                                <small class="text-muted">{{ $child->products ? $child->products->count() : 0 }} products</small>
                              </div>
                              <div class="btn-group">
                                <a href="{{ route('admin.product-categories.edit', $child->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                  <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('admin.products.create', ['category_id' => $child->id]) }}" class="btn btn-sm btn-outline-success" title="Add Product">
                                  <i class="bi bi-plus-circle"></i>
                                </a>
                                <form action="{{ route('admin.product-categories.destroy', $child->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category? This will also delete all child categories.');">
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
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Activate specific tab if URL parameter exists
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    
    if (activeTab === 'categories') {
      const categoriesTab = document.getElementById('categories-tab');
      const categoriesPane = document.getElementById('categories');
      const allProductsTab = document.getElementById('all-Products-tab');
      const allProductsPane = document.getElementById('all-Products');
      
      if (categoriesTab && categoriesPane) {
        // Deactivate All Products tab
        if (allProductsTab) allProductsTab.classList.remove('active');
        if (allProductsPane) allProductsPane.classList.remove('show', 'active');
        
        // Activate Categories tab
        categoriesTab.classList.add('active');
        categoriesPane.classList.add('show', 'active');
      }
    }
  
    // Product Search Functionality - Instant Client-Side Search
    // Products Tab Search
    const ProductSearchInput = document.getElementById('ProductSearch');
    const ProductsTable = document.getElementById('ProductsTable');
    const ProductResults = document.getElementById('searchResults');
    
    if (ProductSearchInput && ProductsTable && ProductResults) {
      ProductSearchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        const rows = ProductsTable.querySelectorAll('tbody tr');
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
          ProductResults.textContent = searchTerm === '' 
            ? `Showing all ${rows.length} Products`
            : `Found ${visibleCount} of ${rows.length} Products`;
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
