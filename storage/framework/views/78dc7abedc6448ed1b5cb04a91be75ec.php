

<?php $__env->startSection('title', 'Create Slider'); ?>

<?php $__env->startSection('content'); ?>
<div class="pagetitle">
  <h1>Create Slider</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('admin.sliders.index')); ?>">Sliders</a></li>
      <li class="breadcrumb-item active">Create</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add New Slider</h5>
          
          <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <form method="POST" action="<?php echo e(route('admin.sliders.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Slider Type <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="type" id="slider_type" class="form-select" required onchange="toggleSliderFields()">
                  <option value="">Select Type</option>
                  <option value="image" <?php echo e(old('type') == 'image' ? 'selected' : ''); ?>>Image</option>
                  <option value="video" <?php echo e(old('type') == 'video' ? 'selected' : ''); ?>>Local Video (Max 5MB)</option>
                  <option value="youtube" <?php echo e(old('type') == 'youtube' ? 'selected' : ''); ?>>YouTube Video</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3" id="image_field" style="display: none;">
              <label class="col-sm-3 col-form-label">Image <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="file" name="image" id="image_input" class="form-control" accept="image/*" onchange="previewImage(this)">
                <small class="text-muted">Max size: 5MB. Formats: JPEG, PNG, JPG, GIF</small>
                <div id="image_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3" id="video_field" style="display: none;">
              <label class="col-sm-3 col-form-label">Video <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="file" name="video" id="video_input" class="form-control" accept="video/*" onchange="previewVideo(this)">
                <small class="text-muted">Max size: 5MB. Formats: MP4, AVI, MOV, WMV</small>
                <div id="video_preview" class="mt-2"></div>
              </div>
            </div>
            
            <div class="row mb-3" id="youtube_field" style="display: none;">
              <label class="col-sm-3 col-form-label">YouTube URL <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <input type="url" name="youtube_url" id="youtube_input" class="form-control" value="<?php echo e(old('youtube_url')); ?>" placeholder="https://www.youtube.com/watch?v=...">
                <small class="text-muted">Enter full YouTube video URL</small>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Title</label>
              <div class="col-sm-9">
                <input type="text" name="title" class="form-control" value="<?php echo e(old('title')); ?>" placeholder="Enter slider title">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Subtitle</label>
              <div class="col-sm-9">
                <input type="text" name="subtitle" class="form-control" value="<?php echo e(old('subtitle')); ?>" placeholder="Enter slider subtitle">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">CTA Button Text</label>
              <div class="col-sm-9">
                <input type="text" name="cta_button_text" class="form-control" value="<?php echo e(old('cta_button_text')); ?>" placeholder="e.g., Shop Now">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">CTA Button Link</label>
              <div class="col-sm-9">
                <input type="text" name="cta_button_link" class="form-control" value="<?php echo e(old('cta_button_link')); ?>" placeholder="e.g., /shop or https://example.com">
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
              <div class="col-sm-9">
                <select name="status" class="form-select" required>
                  <option value="active" <?php echo e(old('status') == 'active' ? 'selected' : ''); ?>>Active</option>
                  <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                </select>
              </div>
            </div>
            
            <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Order</label>
              <div class="col-sm-9">
                <input type="number" name="order" class="form-control" value="<?php echo e(old('order', 0)); ?>" min="0">
                <small class="text-muted">Lower numbers appear first</small>
              </div>
            </div>
            
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Create Slider</button>
              <a href="<?php echo e(route('admin.sliders.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function toggleSliderFields() {
  const type = document.getElementById('slider_type').value;
  
  // Hide all fields
  document.getElementById('image_field').style.display = 'none';
  document.getElementById('video_field').style.display = 'none';
  document.getElementById('youtube_field').style.display = 'none';
  
  // Clear inputs
  document.getElementById('image_input').value = '';
  document.getElementById('video_input').value = '';
  document.getElementById('youtube_input').value = '';
  document.getElementById('image_preview').innerHTML = '';
  document.getElementById('video_preview').innerHTML = '';
  
  // Show relevant field
  if (type === 'image') {
    document.getElementById('image_field').style.display = 'block';
    document.getElementById('image_input').required = true;
  } else if (type === 'video') {
    document.getElementById('video_field').style.display = 'block';
    document.getElementById('video_input').required = true;
  } else if (type === 'youtube') {
    document.getElementById('youtube_field').style.display = 'block';
    document.getElementById('youtube_input').required = true;
  }
  
  // Remove required from hidden fields
  if (type !== 'image') {
    document.getElementById('image_input').required = false;
  }
  if (type !== 'video') {
    document.getElementById('video_input').required = false;
  }
  if (type !== 'youtube') {
    document.getElementById('youtube_input').required = false;
  }
}

function previewImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('image_preview').innerHTML = '<img src="' + e.target.result + '" style="max-width: 300px; max-height: 200px; margin-top: 10px;" class="rounded">';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function previewVideo(input) {
  if (input.files && input.files[0]) {
    const file = input.files[0];
    const url = URL.createObjectURL(file);
    document.getElementById('video_preview').innerHTML = '<video src="' + url + '" controls style="max-width: 300px; max-height: 200px; margin-top: 10px;" class="rounded"></video>';
  }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  if (document.getElementById('slider_type').value) {
    toggleSliderFields();
  }
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/admin/sliders/create.blade.php ENDPATH**/ ?>