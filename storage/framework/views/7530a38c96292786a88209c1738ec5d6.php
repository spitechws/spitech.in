<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">
    <?php $__currentLoopData = $menuItems ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(isset($item['children'])): ?>
        
        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#<?php echo e(str_replace(' ', '-', strtolower($item['title']))); ?>-nav" data-bs-toggle="collapse" href="#">
            <i class="bi <?php echo e($item['icon']); ?>"></i><span><?php echo e($item['title']); ?></span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="<?php echo e(str_replace(' ', '-', strtolower($item['title']))); ?>-nav" class="nav-content collapse <?php echo e(collect($item['children'])->contains(function($child) { return $child['active'] ?? false; }) ? 'show' : ''); ?>" data-bs-parent="#sidebar-nav">
            <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li>
                <a href="<?php echo e(route($child['route'])); ?>" class="<?php echo e($child['active'] ?? false ? 'active' : ''); ?>">
                  <i class="bi bi-circle"></i><span><?php echo e($child['title']); ?></span>
                </a>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </li>
      <?php else: ?>
        
        <li class="nav-item">
          <a class="nav-link <?php echo e($item['active'] ?? false ? '' : 'collapsed'); ?>" href="<?php echo e(route($item['route'])); ?>">
            <i class="bi <?php echo e($item['icon']); ?>"></i>
            <span><?php echo e($item['title']); ?></span>
          </a>
        </li>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </ul>
</aside><!-- End Sidebar-->
<?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/admin/partials/sidebar.blade.php ENDPATH**/ ?>