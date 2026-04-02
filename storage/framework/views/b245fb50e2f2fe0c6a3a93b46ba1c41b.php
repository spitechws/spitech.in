<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <?php
    $adminPanelTitle = \App\Models\Setting::get('admin_panel_title', config('app.name') . ' Admin');
  ?>
  <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - <?php echo e($adminPanelTitle); ?></title>
  <meta name="robots" content="noindex, nofollow">
  <meta content="" name="description">
  <meta content="" name="keywords">
  
  <!-- Favicons -->
  <link href="<?php echo e(asset('admin/img/favicon.png')); ?>" rel="icon">
  <link href="<?php echo e(asset('admin/img/apple-touch-icon.png')); ?>" rel="apple-touch-icon">
  
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="<?php echo e(asset('admin/vendors/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="<?php echo e(asset('admin/vendors/boxicons/css/boxicons.min.css')); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('admin/vendors/quill/quill.snow.css')); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('admin/vendors/quill/quill.bubble.css')); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('admin/vendors/remixicon/remixicon.css')); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('admin/vendors/simple-datatables/style.css')); ?>" rel="stylesheet">
  
  <!-- Template Main CSS File -->
  <link href="<?php echo e(asset('admin/css/style.css')); ?>?v=<?php echo e(time()); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('admin/css/professional-theme.css')); ?>?v=<?php echo e(time()); ?>" rel="stylesheet">
  
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
  <?php echo $__env->make('admin.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('admin.partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  
  <main id="main" class="main">
    <?php echo $__env->yieldContent('content'); ?>
  </main><!-- End #main -->
  
  <?php echo $__env->make('admin.partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  
  <!-- Vendor JS Files -->
  <script src="<?php echo e(asset('admin/vendors/apexcharts/apexcharts.min.js')); ?>"></script>
  <script src="<?php echo e(asset('admin/vendors/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
  <script src="<?php echo e(asset('admin/vendors/chart.js/chart.umd.js')); ?>"></script>
  <script src="<?php echo e(asset('admin/vendors/echarts/echarts.min.js')); ?>"></script>
  <script src="<?php echo e(asset('admin/vendors/quill/quill.js')); ?>"></script>
  <script src="<?php echo e(asset('admin/vendors/simple-datatables/simple-datatables.js')); ?>"></script>
  
  <!-- CKEditor 5 (For Rich Text Editing) -->
  <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
  
  <!-- Template Main JS File -->
  <script src="<?php echo e(asset('admin/js/main.js')); ?>"></script>
  
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/admin/layouts/app.blade.php ENDPATH**/ ?>