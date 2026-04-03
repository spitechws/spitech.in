<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  @php
    $adminPanelTitle = \App\Models\Setting::get('admin_panel_title', 'Admin Panel');
    $loginLogo = \App\Models\Setting::get('admin_login_logo');
    $loginBg = \App\Models\Setting::get('admin_login_bg');
  @endphp
  <title>Admin Login - {{ $adminPanelTitle }}</title>
  <meta name="robots" content="noindex, nofollow">
  
  <!-- Favicons -->
  <link href="{{ asset('admin/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('admin/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
  
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="{{ asset('admin/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('admin/vendors/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/vendors/remixicon/remixicon.css') }}" rel="stylesheet">
  
  <!-- Template Main CSS File -->
  <link href="{{ asset('admin/css/style.css') }}" rel="stylesheet">
  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .login-left-section {
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      position: relative;
    }
    .login-left-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(65, 84, 241, 0.9) 0%, rgba(46, 202, 106, 0.9) 100%);
      z-index: 1;
    }
    .login-left-content {
      position: relative;
      z-index: 2;
    }
    .login-form-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    .form-control:focus {
      border-color: #4154f1;
      box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.25);
    }
    .btn-primary {
      background: linear-gradient(135deg, #4154f1 0%, #2eca6a 100%);
      border: none;
      padding: 12px;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(65, 84, 241, 0.4);
    }
    .login-icon {
      color: #4154f1;
      font-size: 1.2rem;
    }
  </style>
</head>

<body>
  <main>
    <div class="container-fluid p-0">
      <div class="row g-0 min-vh-100">
        <!-- Left Side - Background Image -->
        <div class="col-lg-6 d-none d-lg-flex login-left-section align-items-center justify-content-center p-0" @if($loginBg) style="background-image: url('{{ asset('storage/' . $loginBg) }}');" @endif>
          <div class="login-left-content text-center text-white px-5">
            <div class="mb-4">
              @if($loginLogo)
                <img src="{{ asset('storage/' . $loginLogo) }}" alt="{{ $adminPanelTitle }}" style="max-height: 120px; filter: brightness(0) invert(1);">
              @else
                <img src="{{ asset('admin/img/logo.png') }}" alt="{{ $adminPanelTitle }}" style="max-height: 120px; filter: brightness(0) invert(1);">
              @endif
            </div>
            <h2 class="mb-3 fw-bold">{{ $adminPanelTitle }}</h2>
            <p class="lead mb-4">Welcome back! Please login to your account.</p>
            <div class="d-flex justify-content-center gap-4">
              <div class="text-center">
                <i class="bi bi-shield-check fs-1 mb-2 d-block"></i>
                <small>Secure Login</small>
              </div>
              <div class="text-center">
                <i class="bi bi-speedometer2 fs-1 mb-2 d-block"></i>
                <small>Fast Access</small>
              </div>
              <div class="text-center">
                <i class="bi bi-lock fs-1 mb-2 d-block"></i>
                <small>Protected</small>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center py-5 px-4">
          <div class="w-100" style="max-width: 450px;">
            <!-- Mobile Logo -->
            <div class="d-flex justify-content-center mb-4 d-lg-none">
              <a href="{{ route('admin.login') }}" class="logo d-flex align-items-center">
                @if($loginLogo)
                  <img src="{{ asset('storage/' . $loginLogo) }}" alt="{{ $adminPanelTitle }}" style="max-height: 60px;">
                @else
                  <img src="{{ asset('admin/img/logo.png') }}" alt="{{ $adminPanelTitle }}">
                @endif
                <span class="ms-2 fw-bold">{{ $adminPanelTitle }}</span>
              </a>
            </div>
            
            <div class="card login-form-card">
              <div class="card-body p-5">
                <div class="text-center mb-4">
                  <h3 class="fw-bold mb-2">Login to Your Account</h3>
                  <p class="text-muted">Enter your email & password to login</p>
                </div>
                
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
                
                @if (session('error'))
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>
                @endif
                
                <form method="POST" action="{{ route('admin.login') }}" novalidate>
                  @csrf
                  
                  <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <div class="input-group">
                      <span class="input-group-text login-icon">
                        <i class="bi bi-envelope"></i>
                      </span>
                      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                      @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                  
                  <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                      <span class="input-group-text login-icon">
                        <i class="bi bi-lock"></i>
                      </span>
                      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Enter your password" required>
                      @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                  
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remember" id="remember" value="true">
                      <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="text-decoration-none small text-primary">Forgot Password?</a>
                  </div>
                  
                  <button class="btn btn-primary w-100 mb-3" type="submit">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                  </button>
                  
                  <div class="text-center">
                    <small class="text-muted">© {{ date('Y') }} {{ $adminPanelTitle }}. All rights reserved.</small>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  
  <!-- Vendor JS Files -->
  <script src="{{ asset('admin/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  
  <!-- Template Main JS File -->
  <script src="{{ asset('admin/js/main.js') }}"></script>
</body>
</html>
