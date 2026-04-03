

<?php $__env->startSection('title', 'FAQs'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>FAQs</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item active">FAQs</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage FAQs</h5>
            <a href="<?php echo e(route('admin.faqs.create')); ?>" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add FAQ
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
                  <th>Question</th>
                  <th>Answer</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><?php echo e($faq->order); ?></td>
                    <td><strong><?php echo e(Str::limit($faq->question, 60)); ?></strong></td>
                    <td><?php echo e(Str::limit($faq->answer, 80)); ?></td>
                    <td>
                      <span class="badge bg-<?php echo e($faq->status == 'active' ? 'success' : 'secondary'); ?>">
                        <?php echo e(ucfirst($faq->status)); ?>

                      </span>
                    </td>
                    <td><?php echo e($faq->created_at->format('M d, Y')); ?></td>
                    <td>
                      <a href="<?php echo e(route('admin.faqs.edit', $faq->id)); ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="<?php echo e(route('admin.faqs.destroy', $faq->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this FAQ?');">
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
                    <td colspan="6" class="text-center">No FAQs found. <a href="<?php echo e(route('admin.faqs.create')); ?>">Create your first FAQ</a></td>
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


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/admin/faqs/index.blade.php ENDPATH**/ ?>