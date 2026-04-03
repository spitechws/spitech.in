

<?php $__env->startSection('title', 'Sliders'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>Sliders</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item">Website Features</li>
      <li class="breadcrumb-item active">Sliders</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Manage Sliders</h5>
            <a href="<?php echo e(route('admin.sliders.create')); ?>" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Slider
            </a>
          </div>
          
          <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?php echo e(session('success')); ?>

              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Order</th>
                <th>Type</th>
                <th>Preview</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td><?php echo e($slider->order); ?></td>
                  <td>
                    <span class="badge bg-<?php echo e($slider->type == 'image' ? 'primary' : ($slider->type == 'video' ? 'info' : 'danger')); ?>">
                      <?php echo e(ucfirst($slider->type)); ?>

                    </span>
                  </td>
                  <td>
                    <?php if($slider->type == 'image' && $slider->image): ?>
                      <img src="<?php echo e(asset('storage/' . $slider->image)); ?>" alt="Slider" style="width: 100px; height: 60px; object-fit: cover;" class="rounded">
                    <?php elseif($slider->type == 'video' && $slider->video): ?>
                      <video src="<?php echo e(asset('storage/' . $slider->video)); ?>" style="width: 100px; height: 60px; object-fit: cover;" class="rounded" controls></video>
                    <?php elseif($slider->type == 'youtube' && $slider->youtube_url): ?>
                      <div class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 60px;">
                        <i class="bi bi-youtube"></i>
                      </div>
                    <?php else: ?>
                      <span class="text-muted">No preview</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo e($slider->title ?? '-'); ?></td>
                  <td>
                    <span class="badge bg-<?php echo e($slider->status == 'active' ? 'success' : 'secondary'); ?>">
                      <?php echo e(ucfirst($slider->status)); ?>

                    </span>
                  </td>
                  <td>
                    <a href="<?php echo e(route('admin.sliders.edit', $slider->id)); ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="<?php echo e(route('admin.sliders.destroy', $slider->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this slider?');">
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
                  <td colspan="6" class="text-center">No sliders found. <a href="<?php echo e(route('admin.sliders.create')); ?>">Create your first slider</a></td>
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


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/admin/sliders/index.blade.php ENDPATH**/ ?>