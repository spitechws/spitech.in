

<?php $__env->startSection('title', 'Blog Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1><i class="bi bi-journal-text me-2"></i>Blog Posts</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Blog Posts</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title">Manage Blog Posts</h5>
            <a href="<?php echo e(route('admin.blog.create')); ?>" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add New Post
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
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Featured Image</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Author</th>
                  <th>Status</th>
                  <th>Views</th>
                  <th>Published</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td>
                      <?php if($post->featured_image): ?>
                        <img src="<?php echo e(asset('storage/' . $post->featured_image)); ?>" alt="<?php echo e($post->title); ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                      <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 40px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <strong><?php echo e(Str::limit($post->title, 50)); ?></strong>
                      <br>
                      <small class="text-muted">Slug: <?php echo e($post->slug); ?></small>
                    </td>
                    <td>
                      <?php if($post->category): ?>
                        <span class="badge bg-info"><?php echo e($post->category); ?></span>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo e($post->author_name); ?></td>
                    <td>
                      <?php if($post->is_published): ?>
                        <span class="badge bg-success">Published</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Draft</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo e(number_format($post->view_count)); ?></td>
                    <td>
                      <?php if($post->published_at): ?>
                        <?php echo e($post->published_at->format('M d, Y')); ?>

                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="<?php echo e(route('admin.blog.show', $post->id)); ?>" class="btn btn-info" title="View">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?php echo e(route('admin.blog.edit', $post->id)); ?>" class="btn btn-warning text-white" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </a>
                        <form action="<?php echo e(route('admin.blog.destroy', $post->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="btn btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="9" class="text-center py-4">
                      <i class="bi bi-inbox display-4 text-muted"></i>
                      <p class="mt-3">No blog posts found.</p>
                      <a href="<?php echo e(route('admin.blog.create')); ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Create Your First Post
                      </a>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <?php if($posts->hasPages()): ?>
            <div class="mt-3">
              <?php echo e($posts->links()); ?>

            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/admin/blog/index.blade.php ENDPATH**/ ?>