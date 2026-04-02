

<?php $__env->startSection('title', 'Login Activity'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>Login Activity</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.settings.index')); ?>">Settings</a></li>
      <li class="breadcrumb-item active">Login Activity</li>
    </ol>
  </nav>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card primary">
      <div class="card-icon">
        <i class="bi bi-clock-history"></i>
      </div>
      <h6>Total Sessions</h6>
      <h3><?php echo e($stats['total_sessions']); ?></h3>
      <p>All login sessions</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card success">
      <div class="card-icon">
        <i class="bi bi-wifi"></i>
      </div>
      <h6>Active Sessions</h6>
      <h3><?php echo e($stats['active_sessions']); ?></h3>
      <p>Currently online</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card warning">
      <div class="card-icon">
        <i class="bi bi-box-arrow-right"></i>
      </div>
      <h6>Completed Sessions</h6>
      <h3><?php echo e($stats['completed_sessions']); ?></h3>
      <p>Logged out sessions</p>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="stats-card info">
      <div class="card-icon">
        <i class="bi bi-laptop"></i>
      </div>
      <h6>Unique Devices</h6>
      <h3><?php echo e($stats['unique_devices']); ?></h3>
      <p>Different devices used</p>
    </div>
  </div>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="card-title mb-0"><i class="bi bi-funnel me-2"></i>Filters</h5>
  </div>
  <div class="card-body">
    <form method="GET" action="<?php echo e(route('admin.settings.login-activity.index')); ?>" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Search Admin</label>
        <input type="text" name="search" class="form-control" placeholder="Name or email" value="<?php echo e(request('search')); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Device</label>
        <select name="device" class="form-select">
          <option value="">All Devices</option>
          <option value="Desktop" <?php echo e(request('device') == 'Desktop' ? 'selected' : ''); ?>>Desktop</option>
          <option value="Mobile" <?php echo e(request('device') == 'Mobile' ? 'selected' : ''); ?>>Mobile</option>
          <option value="Tablet" <?php echo e(request('device') == 'Tablet' ? 'selected' : ''); ?>>Tablet</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">From Date</label>
        <input type="date" name="from_date" class="form-control" value="<?php echo e(request('from_date')); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">To Date</label>
        <input type="date" name="to_date" class="form-control" value="<?php echo e(request('to_date')); ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active</option>
          <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
        </select>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-search"></i>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Login Activities Table -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0"><i class="bi bi-people me-2"></i>All Login Activities</h5>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Admin</th>
            <th>Device</th>
            <th>Browser</th>
            <th>Platform</th>
            <th>Location</th>
            <th>Login Time</th>
            <th>Duration</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="<?php echo e(is_null($activity->logout_at) ? 'table-active' : ''); ?>">
            <td>
              <div class="d-flex align-items-center">
                <?php if($activity->user->profile_image): ?>
                <img src="<?php echo e(asset('storage/admin/profile/' . $activity->user->profile_image)); ?>" alt="<?php echo e($activity->user->name); ?>" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid var(--primary-color);">
                <?php else: ?>
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; margin-right: 10px;">
                  <?php echo e(strtoupper(substr($activity->user->name, 0, 1))); ?>

                </div>
                <?php endif; ?>
                <div>
                  <strong style="color: var(--text-primary);"><?php echo e($activity->user->name); ?></strong>
                  <br>
                  <small style="color: var(--text-muted);"><?php echo e($activity->user->email); ?></small>
                </div>
              </div>
            </td>
            <td>
              <span style="font-weight: 600;">
                <i class="bi bi-laptop me-1"></i><?php echo e($activity->device); ?>

              </span>
            </td>
            <td>
              <span class="badge bg-primary"><?php echo e($activity->browser); ?></span>
            </td>
            <td><?php echo e($activity->platform); ?></td>
            <td>
              <i class="bi bi-geo-alt me-1"></i><?php echo e($activity->location); ?>

              <br>
              <small style="color: var(--text-muted);"><?php echo e($activity->ip_address); ?></small>
            </td>
            <td>
              <div style="font-weight: 600;"><?php echo e($activity->login_at->format('M d, h:i A')); ?></div>
              <small style="color: var(--text-muted);"><?php echo e($activity->login_at->diffForHumans()); ?></small>
            </td>
            <td>
              <?php if(is_null($activity->logout_at)): ?>
              <span class="badge bg-success">Active</span>
              <?php else: ?>
              <strong style="color: var(--success-color);"><?php echo e($activity->formatted_duration); ?></strong>
              <?php endif; ?>
            </td>
            <td>
              <?php if(is_null($activity->logout_at)): ?>
              <span class="badge bg-success">
                <i class="bi bi-wifi me-1"></i>Online
              </span>
              <?php else: ?>
              <span class="badge bg-secondary">
                <i class="bi bi-box-arrow-right me-1"></i>Logged Out
              </span>
              <?php endif; ?>
            </td>
            <td>
              <a href="<?php echo e(route('admin.settings.login-activity.show', $activity)); ?>" class="btn btn-sm btn-info">
                <i class="bi bi-eye"></i> Details
              </a>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="9" class="text-center py-5">
              <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4>No Activity Yet</h4>
                <p>Admin login activities will appear here</p>
              </div>
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if($activities->hasPages()): ?>
  <div class="card-footer">
    <?php echo e($activities->links()); ?>

  </div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/admin/settings/login-activity/index.blade.php ENDPATH**/ ?>