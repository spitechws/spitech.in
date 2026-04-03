

<?php $__env->startSection('title', 'Apply for ' . $job->title . ' | SpiTech'); ?>
<?php $__env->startSection('description', 'Apply for the position of ' . $job->title . ' at SpiTech. Submit your application online.'); ?>
<?php $__env->startSection('keywords', 'Apply Job, ' . $job->title . ', Job Application, Career Opportunity'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'apply-job';
    $breadcrumbData = ['job_title' => Str::limit($job->title, 50)];
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!--==============================
    Application Form Section
============================== -->
<section class="space-top space-bottom">
    <div class="container">
        <div class="row g-5">
            <!-- Job Info Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3"><?php echo e($job->title); ?></h4>
                        
                      

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-building me-2"></i><strong>Department:</strong>
                            </small>
                            <span><?php echo e($job->department); ?></span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-map-marker-alt me-2"></i><strong>Location:</strong>
                            </small>
                            <span><?php echo e($job->location); ?></span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-chart-line me-2"></i><strong>Experience:</strong>
                            </small>
                            <span><?php echo e($job->experience_level); ?></span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-rupee-sign me-2"></i><strong>Salary:</strong>
                            </small>
                            <?php if($job->min_salary && $job->max_salary): ?>
                                <span class="fw-bold">₹<?php echo e(number_format($job->min_salary)); ?> - ₹<?php echo e(number_format($job->max_salary)); ?> LPA</span>
                            <?php else: ?>
                                <span class="fw-bold">Negotiable</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-users me-2"></i><strong>Vacancies:</strong>
                            </small>
                            <span><?php echo e($job->vacancies); ?> Position<?php echo e($job->vacancies > 1 ? 's' : ''); ?></span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-calendar-times me-2"></i><strong>Deadline:</strong>
                            </small>
                            <span class="text-danger"><?php echo e($job->deadline->format('F d, Y')); ?></span>
                        </div>

                        <hr>

                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Note:</strong> Please ensure your resume is in PDF format and does not exceed 2MB.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow">
                    <div class="card-body p-5">
                        <h3 class="mb-4">Application Form</h3>
                        <p class="text-muted mb-4">Fill out the form below to apply for this position. All fields marked with * are required.</p>

                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?php echo e(route('apply-job-submit', $job->id)); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <!-- Personal Information -->
                            <h5 class="mb-3 pb-2 border-bottom">Personal Information</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="full_name" value="<?php echo e(old('full_name')); ?>" required>
                                    <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="email" value="<?php echo e(old('email')); ?>" required>
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="phone" value="<?php echo e(old('phone')); ?>" required>
                                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="linkedin" class="form-label">LinkedIn Profile</label>
                                    <input type="url" name="linkedin" class="form-control <?php $__errorArgs = ['linkedin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="linkedin" value="<?php echo e(old('linkedin')); ?>" placeholder="https://linkedin.com/in/yourprofile">
                                    <?php $__errorArgs = ['linkedin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="portfolio_url" class="form-label">Portfolio Website</label>
                                    <input type="url" name="portfolio_url" class="form-control <?php $__errorArgs = ['portfolio_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="portfolio_url" value="<?php echo e(old('portfolio_url')); ?>" placeholder="https://yourportfolio.com">
                                    <?php $__errorArgs = ['portfolio_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <!-- Cover Letter -->
                            <h5 class="mb-3 pb-2 border-bottom">Cover Letter</h5>
                            
                            <div class="mb-4">
                                <label for="cover_letter" class="form-label">Why should we hire you? *</label>
                                <textarea name="cover_letter" class="form-control <?php $__errorArgs = ['cover_letter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="cover_letter" rows="6" required><?php echo e(old('cover_letter')); ?></textarea>
                                <small class="form-text text-muted">Tell us about your skills, experience, and why you're interested in this role (minimum 100 characters)</small>
                                <?php $__errorArgs = ['cover_letter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Resume Upload -->
                            <h5 class="mb-3 pb-2 border-bottom">Resume</h5>
                            
                            <div class="mb-4">
                                <label for="resume" class="form-label">Upload Resume (PDF only) *</label>
                                <input type="file" name="resume" class="form-control <?php $__errorArgs = ['resume'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="resume" accept=".pdf,application/pdf" required>
                                <small class="form-text text-muted">
                                    <i class="fas fa-file-pdf me-1"></i>PDF format only &bull; 
                                    <i class="fas fa-weight-hanging me-1"></i>Maximum file size: 2MB
                                </small>
                                <?php $__errorArgs = ['resume'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Additional Questions (Dynamic based on job) -->
                            <?php if($job->department == 'Technology' || $job->department == 'Development'): ?>
                                <h5 class="mb-3 pb-2 border-bottom">Technical Questions</h5>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label for="github_url" class="form-label">GitHub/Code Repository URL</label>
                                        <input type="url" name="github_url" class="form-control" 
                                               id="github_url" placeholder="https://github.com/yourusername">
                                        <small class="form-text text-muted">Share your GitHub profile or any code samples</small>
                                    </div>

                                    <div class="col-12">
                                        <label for="years_experience" class="form-label">Years of Relevant Experience</label>
                                        <select name="years_experience" class="form-select">
                                            <option value="">Select...</option>
                                            <option value="Fresher">Fresher (0 years)</option>
                                            <option value="1-2">1-2 years</option>
                                            <option value="3-5">3-5 years</option>
                                            <option value="5+">5+ years</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label for="skills" class="form-label">Key Technical Skills</label>
                                        <input type="text" name="skills" class="form-control" 
                                               id="skills" placeholder="e.g., PHP, Laravel, React, Node.js">
                                        <small class="form-text text-muted">Separate skills with commas</small>
                                    </div>
                                </div>
                            <?php elseif($job->department == 'Design'): ?>
                                <h5 class="mb-3 pb-2 border-bottom">Design Portfolio</h5>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label for="behance_url" class="form-label">Behance/Dribbble Profile</label>
                                        <input type="url" name="behance_url" class="form-control" 
                                               id="behance_url" placeholder="https://behance.net/yourprofile">
                                    </div>

                                    <div class="col-12">
                                        <label for="design_tools" class="form-label">Design Tools You Use</label>
                                        <input type="text" name="design_tools" class="form-control" 
                                               id="design_tools" placeholder="e.g., Figma, Adobe XD, Photoshop, Illustrator">
                                    </div>
                                </div>
                            <?php elseif($job->department == 'Marketing'): ?>
                                <h5 class="mb-3 pb-2 border-bottom">Marketing Experience</h5>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label for="campaigns" class="form-label">Describe a successful campaign you managed</label>
                                        <textarea name="campaigns" class="form-control" id="campaigns" rows="3"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <label for="marketing_channels" class="form-label">Marketing Channels Expertise</label>
                                        <select name="marketing_channels" class="form-select">
                                            <option value="">Select...</option>
                                            <option value="SEO">SEO</option>
                                            <option value="Social Media">Social Media Marketing</option>
                                            <option value="Content Marketing">Content Marketing</option>
                                            <option value="PPC">PPC/Google Ads</option>
                                            <option value="Email Marketing">Email Marketing</option>
                                            <option value="All of the above">All of the above</option>
                                        </select>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Terms and Conditions -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I hereby declare that the information provided is true and correct to the best of my knowledge.
                                    </label>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?php echo e(route('current-openings')); ?>" class="btn btn-outline-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Openings
                                </a>
                                <button type="submit" class="btn btn-primary px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .sticky-top {
        transition: all 0.3s ease;
    }
    h3, .h3 {
        font-size: 27px;
}.h5, h5 {
    font-size: 22px;
}
    .form-control:focus,
    .form-select:focus {
        border-color: #344e41;
        box-shadow: 0 0 0 0.2rem rgba(52, 78, 65, 0.25);
    }

    .btn-primary {
        background-color: #344e41;
        border-color: #344e41;
    }

    .btn-primary:hover {
        background-color: #2d4238;
        border-color: #2d4238;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Resume file size validation
    document.getElementById('resume').addEventListener('change', function(e) {
        const file = this.files[0];
        if (file && file.type !== 'application/pdf') {
            alert('Only PDF files are allowed!');
            this.value = '';
            return;
        }
        if (file && file.size > 2 * 1024 * 1024) {
            alert('File size should not exceed 2MB!');
            this.value = '';
            return;
        }
    });

    // Cover letter character count
    document.getElementById('cover_letter').addEventListener('input', function() {
        const length = this.value.length;
        if (length < 100) {
            this.setCustomValidity('Please write at least 100 characters');
        } else {
            this.setCustomValidity('');
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/apply-job.blade.php ENDPATH**/ ?>