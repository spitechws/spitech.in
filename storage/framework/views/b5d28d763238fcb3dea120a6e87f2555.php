

<?php $__env->startSection('title', 'Contact Messages'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
    <h1><i class="bi bi-envelope-paper me-2"></i>Contact Messages</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
            <li class="breadcrumb-item active">Messages</li>
        </ol>
    </nav>
</div>

<div class="container-fluid">
    <!-- Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card primary">
                <div class="card-icon"><i class="bi bi-envelope"></i></div>
                <h6>Total Messages</h6>
                <h3><?php echo e($messages->total()); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="card-icon"><i class="bi bi-envelope-open"></i></div>
                <h6>New Messages</h6>
                <h3><?php echo e($messages->where('is_read', false)->count()); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="card-icon"><i class="bi bi-check-circle"></i></div>
                <h6>Read Messages</h6>
                <h3><?php echo e($messages->where('is_read', true)->count()); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="card-icon"><i class="bi bi-calendar"></i></div>
                <h6>This Month</h6>
                <h3><?php echo e($messages->where('created_at', '>=', now()->startOfMonth())->count()); ?></h3>
            </div>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="row mb-3">
        <div class="col-md-12">
            <form action="<?php echo e(route('admin.contact-messages.index')); ?>" method="GET" class="d-flex gap-2">
                <div class="input-group flex-grow-1">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, email, phone or message..." 
                           value="<?php echo e(request('search')); ?>">
                </div>
                <select name="status" class="form-select" style="width: 200px;">
                    <option value="">All Status</option>
                    <option value="unread" <?php echo e(request('status') == 'unread' ? 'selected' : ''); ?>>Unread</option>
                    <option value="read" <?php echo e(request('status') == 'read' ? 'selected' : ''); ?>>Read</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
                <?php if(request('search') || request('status')): ?>
                <a href="<?php echo e(route('admin.contact-messages.index')); ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?php if($messages->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e($message->is_read ? 'table-light' : 'table-active fw-bold'); ?>">
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($message->name); ?></td>
                            <td>
                                <a href="mailto:<?php echo e($message->email); ?>"><?php echo e($message->email); ?></a>
                            </td>
                            <td><?php echo e($message->phone ?? '-'); ?></td>
                            <td><?php echo e($message->service ?? 'N/A'); ?></td>
                            <td><?php echo e($message->created_at ? $message->created_at->diffForHumans() : 'N/A'); ?></td>
                            <td>
                                <?php if($message->is_read): ?>
                                    <span class="badge bg-secondary">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">New</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?php echo e(route('admin.contact-messages.show', $message)); ?>" class="btn btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if(!$message->is_read): ?>
                                    <form action="<?php echo e(route('admin.contact-messages.mark-as-read', ['message' => $message->id])); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success" title="Mark as Read">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('admin.contact-messages.destroy', ['message' => $message->id])); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?')">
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
            <!-- Pagination -->
            <?php if($messages->hasPages()): ?>
            <div class="mt-3">
                <?php echo e($messages->links()); ?>

            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="mt-3">No Messages Yet</h4>
                <p class="text-muted">When visitors submit the contact form, their messages will appear here.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/admin/contact-messages/index.blade.php ENDPATH**/ ?>