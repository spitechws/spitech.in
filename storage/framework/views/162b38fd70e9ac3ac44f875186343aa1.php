

<?php $__env->startSection('title', 'General Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>General Settings</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item">Settings</li>
      <li class="breadcrumb-item active">General Settings</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Manage application-wide settings</h5>
          
          <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?php echo e(session('success')); ?>

              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Website Name</label>
              <div class="col-sm-9">
                <input type="text" name="website_name" class="form-control" value="<?php echo e($settings['website_name'] ?? ''); ?>" required>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Website Tagline</label>
              <div class="col-sm-9">
                <input type="text" name="website_tagline" class="form-control" value="<?php echo e($settings['website_tagline'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Copyright Text</label>
              <div class="col-sm-9">
                <input type="text" name="copyright_text" class="form-control" value="<?php echo e($settings['copyright_text'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Logo</label>
              <div class="col-sm-9">
                <?php if(isset($settings['logo']) && $settings['logo']): ?>
                  <img src="<?php echo e(asset('storage/' . $settings['logo'])); ?>" alt="Logo" class="mb-2" style="max-height: 60px;">
                <?php endif; ?>
                <input type="file" name="logo" class="form-control" accept="image/*">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Favicon</label>
              <div class="col-sm-9">
                <?php if(isset($settings['favicon']) && $settings['favicon']): ?>
                  <img src="<?php echo e(asset('storage/' . $settings['favicon'])); ?>" alt="Favicon" class="mb-2" style="max-height: 32px;">
                <?php endif; ?>
                <input type="file" name="favicon" class="form-control" accept="image/*">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Maintenance Mode</label>
              <div class="col-sm-9">
                <select name="maintenance_mode" class="form-select">
                  <option value="0" <?php echo e(($settings['maintenance_mode'] ?? '0') == '0' ? 'selected' : ''); ?>>Disabled</option>
                  <option value="1" <?php echo e(($settings['maintenance_mode'] ?? '0') == '1' ? 'selected' : ''); ?>>Enabled</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Debug Mode</label>
              <div class="col-sm-9">
                <select name="debug_mode" class="form-select">
                  <option value="0" <?php echo e(($settings['debug_mode'] ?? '0') == '0' ? 'selected' : ''); ?>>Disabled</option>
                  <option value="1" <?php echo e(($settings['debug_mode'] ?? '0') == '1' ? 'selected' : ''); ?>>Enabled</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Session Timeout (minutes)</label>
              <div class="col-sm-9">
                <input type="number" name="session_timeout" class="form-control" value="<?php echo e($settings['session_timeout'] ?? '120'); ?>" min="1">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Maximum File Size (KB)</label>
              <div class="col-sm-9">
                <input type="number" name="max_file_size" class="form-control" value="<?php echo e($settings['max_file_size'] ?? '2048'); ?>" min="1">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Contact Email</label>
              <div class="col-sm-9">
                <input type="email" name="contact_email" class="form-control" value="<?php echo e($settings['contact_email'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Alternate Email</label>
              <div class="col-sm-9">
                <input type="email" name="contact_email_alt" class="form-control" value="<?php echo e($settings['contact_email_alt'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Contact Phone</label>
              <div class="col-sm-9">
                <input type="text" name="contact_phone" class="form-control" value="<?php echo e($settings['contact_phone'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Alternate Phone</label>
              <div class="col-sm-9">
                <input type="text" name="contact_phone_alt" class="form-control" value="<?php echo e($settings['contact_phone_alt'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">WhatsApp Number</label>
              <div class="col-sm-9">
                <input type="text" name="whatsapp_number" class="form-control" value="<?php echo e($settings['whatsapp_number'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Contact Address</label>
              <div class="col-sm-9">
                <textarea name="contact_address" class="form-control" rows="3"><?php echo e($settings['contact_address'] ?? ''); ?></textarea>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Facebook URL</label>
              <div class="col-sm-9">
                <input type="url" name="facebook_url" class="form-control" value="<?php echo e($settings['facebook_url'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Instagram URL</label>
              <div class="col-sm-9">
                <input type="url" name="instagram_url" class="form-control" value="<?php echo e($settings['instagram_url'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">YouTube URL</label>
              <div class="col-sm-9">
                <input type="url" name="youtube_url" class="form-control" value="<?php echo e($settings['youtube_url'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">LinkedIn URL</label>
              <div class="col-sm-9">
                <input type="url" name="linkedin_url" class="form-control" value="<?php echo e($settings['linkedin_url'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Twitter URL</label>
              <div class="col-sm-9">
                <input type="url" name="twitter_url" class="form-control" value="<?php echo e($settings['twitter_url'] ?? ''); ?>">
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/admin/settings/index.blade.php ENDPATH**/ ?>