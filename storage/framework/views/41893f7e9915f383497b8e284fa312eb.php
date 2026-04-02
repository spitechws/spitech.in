

<?php $__env->startSection('title', 'Case Studies - Our Success Stories | SpiTech'); ?>
<?php $__env->startSection('description', 'Explore SpiTech\'s successful projects and case studies showcasing our expertise in web development, app development, and digital marketing.'); ?>
<?php $__env->startSection('keywords', 'Case Studies, Success Stories, Portfolio, Client Projects, Web Development Cases'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'case-studies';
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!--==============================
    Case Studies Section
============================== -->
<section class="case-studies-section space">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="sec-title">Our Success Stories</h2>
                <p class="lead">Discover how we've helped clients achieve their goals</p>
            </div>
        </div>
        <!-- Case studies will be added here -->
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Case studies coming soon!
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/frontend/pages/case-studies.blade.php ENDPATH**/ ?>