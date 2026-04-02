

<?php $__env->startSection('title', 'Industries'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-building me-2"></i>Industries Management
                </h3>
                <a href="<?php echo e(route('admin.industries.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Industry
                </a>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if($industries->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Name</th>
                            <th>Icon</th>
                            <th>Solutions</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $industries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($industry->order); ?></td>
                            <td>
                                <strong><?php echo e($industry->name); ?></strong>
                                <br><small class="text-muted"><?php echo e($industry->slug); ?></small>
                            </td>
                            <td>
                                <?php if($industry->icon_class): ?>
                                <i class="<?php echo e($industry->icon_class); ?> fs-4"></i>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($industry->solutions && count($industry->solutions) > 0): ?>
                                <span class="badge bg-info"><?php echo e(count($industry->solutions)); ?> solutions</span>
                                <?php else: ?>
                                <span class="text-muted">No solutions</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($industry->is_active): ?>
                                <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?php echo e(route('admin.industries.edit', $industry->id)); ?>" class="btn btn-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.industries.show', $industry->id)); ?>" class="btn btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.industries.destroy', $industry->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="mt-3 text-muted">No industries found. Add your first industry!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/admin/industries/index.blade.php ENDPATH**/ ?>