<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">
  <div class="d-flex align-items-center justify-content-between">
  @php
    $adminPanelTitle = \App\Models\Setting::get('admin_panel_title', config('app.name') . ' Admin');
    $loginLogo = \App\Models\Setting::get('admin_login_logo');
  @endphp
    <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center">
      @if($loginLogo)
        <img src="{{ asset('storage/' . $loginLogo) }}" alt="{{ $adminPanelTitle }}" style="max-height: 40px;">
      @else
        <img src="{{ asset('admin/img/logo.png') }}" alt="{{ $adminPanelTitle }}">
      @endif
      <span class="d-none d-lg-block">{{ $adminPanelTitle }}</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div><!-- End Logo -->
  
  <div class="search-bar">
    <form class="search-form d-flex align-items-center" method="POST" action="#">
      <input type="text" name="query" placeholder="Search" title="Enter search keyword">
      <button type="submit" title="Search"><i class="bi bi-search"></i></button>
    </form>
  </div><!-- End Search Bar -->
  
  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">
      <li class="nav-item dropdown pe-3">
        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          @if(Auth::user()->profile_image)
            <img src="{{ asset('storage/admin/profile/' . Auth::user()->profile_image) }}" alt="Profile" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
          @else
            <img src="{{ asset('admin/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
          @endif
          <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
        </a><!-- End Profile Iamge Icon -->
        
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
            <h6>{{ Auth::user()->name }}</h6>
            <span>Administrator</span>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>
          
          <li>
            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.profile') }}">
              <i class="bi bi-person"></i>
              <span>My Profile</span>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>
          
          <li>
            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.profile.password') }}">
              <i class="bi bi-gear"></i>
              <span>Change Password</span>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>
          
          <li>
            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="bi bi-box-arrow-right"></i>
              <span>Sign Out</span>
            </a>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
              @csrf
            </form>
          </li>
        </ul><!-- End Profile Dropdown Items -->
      </li><!-- End Profile Nav -->
    </ul>
  </nav><!-- End Icons Navigation -->
</header><!-- End Header -->
