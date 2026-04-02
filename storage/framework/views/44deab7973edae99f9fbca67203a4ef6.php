

<?php $__env->startSection('title', 'Tools We Use'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>Tools We Use</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Tools We Use</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Manage Tools & Technologies</h5>
          
          <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?php echo e(session('success')); ?>

              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <div class="mb-3">
            <a href="<?php echo e(route('admin.tools.create')); ?>" class="btn btn-primary">
              <i class="bi bi-plus-circle me-1"></i> Add New Tool
            </a>
          </div>

          <table class="table table-hover">
            <thead>
              <tr>
                <th width="60">Order</th>
                <th width="80">Logo</th>
                <th>Name</th>
                <th>Category</th>
                <th>Status</th>
                <th width="150">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $tools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tool): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td><?php echo e($tool->order); ?></td>
                <td>
                  <?php if($tool->logo): ?>
                    <img src="<?php echo e(asset('storage/' . $tool->logo)); ?>" alt="<?php echo e($tool->name); ?>" style="width: 40px; height: 40px; object-fit: contain;">
                  <?php elseif($tool->icon_class): ?>
                    <i class="<?php echo e($tool->icon_class); ?> fs-4"></i>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?php echo e($tool->name); ?></strong>
                  <?php if($tool->description): ?>
                    <br><small class="text-muted"><?php echo e(Str::limit($tool->description, 50)); ?></small>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if($tool->category): ?>
                    <span class="badge bg-info"><?php echo e($tool->category); ?></span>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if($tool->is_active): ?>
                    <span class="badge bg-success">Active</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Inactive</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <a href="<?php echo e(route('admin.tools.edit', $tool)); ?>" class="btn btn-outline-primary">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="<?php echo e(route('admin.tools.destroy', $tool)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                      <?php echo csrf_field(); ?>
                      <?php echo method_field('DELETE'); ?>
                      <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  <i class="bi bi-inbox fs-1"></i>
                  <p class="mt-2">No tools added yet.</p>
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/admin/tools/index.blade.php ENDPATH**/ ?>