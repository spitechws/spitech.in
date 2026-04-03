<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  @php
    $adminPanelTitle = \App\Models\Setting::get('admin_panel_title', config('app.name') . ' Admin');
  @endphp
  <title>@yield('title', 'Dashboard') - {{ $adminPanelTitle }}</title>
  <meta name="robots" content="noindex, nofollow">
  <meta content="" name="description">
  <meta content="" name="keywords">
  
  <!-- Favicons -->
  <link href="{{ asset('admin/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('admin/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
  
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="{{ asset('admin/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="{{ asset('admin/vendors/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/vendors/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/vendors/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/vendors/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/vendors/simple-datatables/style.css') }}" rel="stylesheet">
  
  <!-- Template Main CSS File -->
  <link href="{{ asset('admin/css/style.css') }}?v={{ time() }}" rel="stylesheet">
  <link href="{{ asset('admin/css/professional-theme.css') }}?v={{ time() }}" rel="stylesheet">
  
  @stack('styles')
</head>

<body>
  @include('admin.partials.header')
  @include('admin.partials.sidebar')
  
  <main id="main" class="main">
    @yield('content')
  </main><!-- End #main -->
  
  @include('admin.partials.footer')
  
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  
  <!-- Vendor JS Files -->
  <script src="{{ asset('admin/vendors/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('admin/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('admin/vendors/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('admin/vendors/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('admin/vendors/quill/quill.js') }}"></script>
  <script src="{{ asset('admin/vendors/simple-datatables/simple-datatables.js') }}"></script>
  
  <!-- CKEditor 5 (For Rich Text Editing) -->
  <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
  
  <!-- Template Main JS File -->
  <script src="{{ asset('admin/js/main.js') }}"></script>
  
  @stack('scripts')
</body>
</html>
