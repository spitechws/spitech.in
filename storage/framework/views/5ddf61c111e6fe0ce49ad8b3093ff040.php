

<?php $__env->startSection('title', 'Partners / Portals'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>Partners / Portals</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Partners</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Partners / Portals</h5>
            <a href="<?php echo e(route('admin.partners.create')); ?>" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Partner
            </a>
          </div>
          
          <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?php echo e(session('success')); ?>

              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <?php echo e(session('error')); ?>

              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Order</th>
                  <th>Logo</th>
                  <th>Name</th>
                  <th>Portal URL</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><?php echo e($partner->order); ?></td>
                    <td>
                      <?php if($partner->logo): ?>
                        <img src="<?php echo e(asset('storage/' . $partner->logo)); ?>" alt="<?php echo e($partner->name); ?>" style="width: 60px; height: 60px; object-fit: contain; background: #f8f9fa; padding: 5px; border-radius: 4px;">
                      <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      <?php endif; ?>
                    </td>
                    <td><strong><?php echo e($partner->name); ?></strong></td>
                    <td>
                      <?php if($partner->portal_url): ?>
                        <a href="<?php echo e($partner->portal_url); ?>" target="_blank" class="text-primary">
                          <i class="bi bi-link-45deg"></i> <?php echo e(Str::limit($partner->portal_url, 30)); ?>

                        </a>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="badge bg-<?php echo e($partner->status == 'active' ? 'success' : 'secondary'); ?>">
                        <?php echo e(ucfirst($partner->status)); ?>

                      </span>
                    </td>
                    <td><?php echo e($partner->created_at->format('M d, Y')); ?></td>
                    <td>
                      <a href="<?php echo e(route('admin.partners.edit', $partner->id)); ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="<?php echo e(route('admin.partners.destroy', $partner->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this partner?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="7" class="text-center">No partners found. <a href="<?php echo e(route('admin.partners.create')); ?>">Create your first partner</a></td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/admin/partners/index.blade.php ENDPATH**/ ?>