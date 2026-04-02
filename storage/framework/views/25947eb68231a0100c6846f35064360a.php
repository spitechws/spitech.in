<?php
    $breadcrumbs = \App\Helpers\Breadcrumb::generate($breadcrumbPage ?? 'default', $breadcrumbData ?? []);
?>

<!--==============================
    Breadcrumb
============================== -->
<div class="breadcumb-wrapper" data-bg-src="assets/img/bg/breadcumb-bg.png">
    <div class="container z-index-common">
        <div class="breadcumb-content">
            <div class="breadcumb-menu-wrap justify-content-center d-flex">
                <div class="breadcumb-menu">
                    <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($item['route'] !== null): ?>
                            <span><a href="<?php echo e(route($item['route'])); ?>"><?php echo e($item['label']); ?></a></span>
                        <?php else: ?>
                            <span><?php echo e($item['label']); ?></span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/partials/breadcrumb.blade.php ENDPATH**/ ?>