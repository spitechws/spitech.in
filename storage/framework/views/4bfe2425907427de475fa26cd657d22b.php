

<?php $__env->startSection('title', 'Current Openings - Join Our Team | SpiTech'); ?>
<?php $__env->startSection('description', 'Explore current job opportunities at SpiTech. Apply online for exciting positions in web development, digital marketing, and more.'); ?>
<?php $__env->startSection('keywords', 'Job Openings, Careers, IT Jobs, Web Developer Jobs, Digital Marketing Jobs, Fresher Jobs, Bilaspur Jobs'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'current-openings';
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!--==============================
    Hiring Process Section - Timeline Style
============================== -->
<section class="space-top " style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title style-2">Our Hiring Process</h2>
            <p class="lead text-muted">Simple, transparent steps to join our team</p>
        </div>

        <!-- Timeline Container - Horizontal -->
        <div class="timeline-horizontal position-relative">
            <!-- Center Line -->
            <div class="position-absolute top-50 start-0 w-100 d-none d-lg-block" style="height: 4px;  border-radius: 2px;"></div>
            
            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-lg col-md-6">
                    <div class="timeline-step text-center position-relative h-100">
                        <div class="step-circle-wrapper mb-3">
                            <div class="step-circle bg-white border border-4 border-primary rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 80px; height: 80px; transition: all 0.3s ease;">
                                <i class="fas fa-file-alt text-primary" style="font-size: 1.8rem;"></i>
                            </div>
                            <div class="step-number bg-gradient text-white fw-bold rounded-circle d-inline-flex align-items-center justify-content-center position-absolute"
                                 style="width: 35px; height: 35px; background: linear-gradient(135deg, #344e41, #588157) !important; box-shadow: 0 4px 15px rgba(52, 78, 65, 0.3); font-size: 1rem;"
                                 translate-middle>
                                1
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #344e41; font-size: 1.05rem;">Apply Online</h5>
                        <p class="text-muted small mb-0 px-2" style="line-height: 1.6; font-size: 0.85rem;">
                            Browse openings and submit application with resume
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-lg col-md-6">
                    <div class="timeline-step text-center position-relative h-100">
                        <div class="step-circle-wrapper mb-3">
                            <div class="step-circle bg-white border border-4 border-success rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 80px; height: 80px; transition: all 0.3s ease;">
                                <i class="fas fa-search text-success" style="font-size: 1.8rem;"></i>
                            </div>
                            <div class="step-number bg-gradient text-white fw-bold rounded-circle d-inline-flex align-items-center justify-content-center position-absolute"
                                 style="width: 35px; height: 35px; background: linear-gradient(135deg, #344e41, #588157) !important; box-shadow: 0 4px 15px rgba(52, 78, 65, 0.3); font-size: 1rem;"
                                 translate-middle>
                                2
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #344e41; font-size: 1.05rem;">Screening</h5>
                        <p class="text-muted small mb-0 px-2" style="line-height: 1.6; font-size: 0.85rem;">
                            HR team reviews your application
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-lg col-md-6">
                    <div class="timeline-step text-center position-relative h-100">
                        <div class="step-circle-wrapper mb-3">
                            <div class="step-circle bg-white border border-4 border-info rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 80px; height: 80px; transition: all 0.3s ease;">
                                <i class="fas fa-laptop-code text-info" style="font-size: 1.8rem;"></i>
                            </div>
                            <div class="step-number bg-gradient text-white fw-bold rounded-circle d-inline-flex align-items-center justify-content-center position-absolute"
                                 style="width: 35px; height: 35px; background: linear-gradient(135deg, #344e41, #588157) !important; box-shadow: 0 4px 15px rgba(52, 78, 65, 0.3); font-size: 1rem;"
                                 translate-middle>
                                3
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #344e41; font-size: 1.05rem;">Technical</h5>
                        <p class="text-muted small mb-0 px-2" style="line-height: 1.6; font-size: 0.85rem;">
                            Technical tests and assignments
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="col-lg col-md-6">
                    <div class="timeline-step text-center position-relative h-100">
                        <div class="step-circle-wrapper mb-3">
                            <div class="step-circle bg-white border border-4 border-warning rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 80px; height: 80px; transition: all 0.3s ease;">
                                <i class="fas fa-users text-warning" style="font-size: 1.8rem;"></i>
                            </div>
                            <div class="step-number bg-gradient text-white fw-bold rounded-circle d-inline-flex align-items-center justify-content-center position-absolute"
                                 style="width: 35px; height: 35px; background: linear-gradient(135deg, #344e41, #588157) !important; box-shadow: 0 4px 15px rgba(52, 78, 65, 0.3); font-size: 1rem;"
                                 translate-middle>
                                4
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #344e41; font-size: 1.05rem;">Interview</h5>
                        <p class="text-muted small mb-0 px-2" style="line-height: 1.6; font-size: 0.85rem;">
                            Meet the team discussion
                        </p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="col-lg col-md-6">
                    <div class="timeline-step text-center position-relative h-100">
                        <div class="step-circle-wrapper mb-3">
                            <div class="step-circle bg-white border border-4 border-success rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 80px; height: 80px; transition: all 0.3s ease;">
                                <i class="fas fa-check-circle text-success" style="font-size: 1.8rem;"></i>
                            </div>
                            <div class="step-number bg-gradient text-white fw-bold rounded-circle d-inline-flex align-items-center justify-content-center position-absolute"
                                 style="width: 35px; height: 35px; background: linear-gradient(135deg, #28a745, #20c997) !important; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3); font-size: 1rem;"
                                 translate-middle>
                                5
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #28a745; font-size: 1.05rem;">Offer</h5>
                        <p class="text-muted small mb-0 px-2" style="line-height: 1.6; font-size: 0.85rem;">
                            Join our amazing team!
                        </p>
                    </div>
                </div>
            </div>
        </div>

   
    </div>
</section>
<!--==============================
    Job Search & Filter Section
============================== -->
<section id="search-jobs" class="py-5" style="background: #f8f9fa;">
    <div class="container py-4">
        <div class="text-center mb-5">
          
            <p class="lead text-muted">Find the perfect position that matches your skills and aspirations</p>
        </div>

        <!-- Search Bar -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="<?php echo e(route('current-openings')); ?>" method="GET" class="row g-3">
                            <div class="col-lg-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-search me-2"></i>Keywords
                                </label>
                                <input type="text" name="search" class="form-control form-control-lg"
                                    placeholder="Job title or keywords" value="<?php echo e(request('search')); ?>">
                            </div>

                            <div class="col-lg-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-briefcase me-2"></i>Department
                                </label>
                                <select name="department" class="form-select form-select-lg">
                                    <option value="">All Departments</option>
                                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($dept); ?>" <?php echo e(request('department') == $dept ? 'selected' : ''); ?>>
                                            <?php echo e($dept); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-lg-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt me-2"></i>Location
                                </label>
                                <select name="location" class="form-select form-select-lg">
                                    <option value="">All Locations</option>
                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($loc); ?>" <?php echo e(request('location') == $loc ? 'selected' : ''); ?>>
                                            <?php echo e($loc); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-lg-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100 btn-lg">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-3">
                    <div class="display-6 text-primary mb-2">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="mb-0"><?php echo e($jobs->count()); ?></h3>
                    <p class="text-muted mb-0">Total Openings</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-3">
                    <div class="display-6 text-success mb-2">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="mb-0"><?php echo e(is_countable($departments) ? count($departments) : 0); ?></h3>
                    <p class="text-muted mb-0">Departments</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-3">
                    <div class="display-6 text-info mb-2">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="mb-0"><?php echo e(is_countable($locations) ? count($locations) : 0); ?></h3>
                    <p class="text-muted mb-0">Locations</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-3">
                    <div class="display-6 text-warning mb-2">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="mb-0"><?php echo e(is_countable($jobTypes) ? count($jobTypes) : 0); ?></h3>
                    <p class="text-muted mb-0">Job Types</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!--==============================
    Job Listings Section
============================== -->
<section id="job-openings" class="space-top ">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title style-2">Available Positions</h2>
            <p class="lead text-muted">Browse through our current openings</p>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($jobs->count() > 0): ?>
            <div class="row g-4">
                <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-12">
                        <div class="job-card-modern position-relative bg-white rounded-4 shadow-sm border-0 overflow-hidden" style="transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);">
                            <!-- Gradient Top Border -->
                            <div class="position-absolute top-0 start-0 w-100" style="height: 5px; background: linear-gradient(90deg, #344e41 0%, #588157 50%, #344e41 100%);"></div>
                            
                            <div class="card-body p-4 p-lg-5">
                                <div class="row align-items-center g-4">
                                    <!-- Left Content -->
                                    <div class="col-lg-8">
                                        <!-- Job Type Badge & Deadline -->
                                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                           
                                            <?php if($job->deadline): ?>
                                                <small class="text-danger fw-medium" style="font-size: 0.85rem;">
                                                    <i class="fas fa-clock me-1"></i>Apply by <?php echo e($job->deadline->format('M d, Y')); ?>

                                                </small>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Job Title -->
                                        <h3 class="mb-3" style="font-weight: 700; font-size: 1.75rem; line-height: 1.3;">
                                            <a href="<?php echo e(route('job-details', $job->slug)); ?>" class="text-decoration-none text-dark hover-text-primary transition-all">
                                                <?php echo e($job->title); ?>

                                            </a>
                                        </h3>
                                        
                                        <!-- Job Meta Info -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-4 mb-3">
                                            <div class="d-flex align-items-center text-muted" style="font-size: 0.9rem;">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(52, 78, 65, 0.1);">
                                                    <i class="fas fa-building text-primary" style="font-size: 0.85rem;"></i>
                                                </div>
                                                <span><?php echo e($job->department); ?></span>
                                            </div>
                                            <div class="d-flex align-items-center text-muted" style="font-size: 0.9rem;">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(40, 167, 69, 0.1);">
                                                    <i class="fas fa-map-marker-alt text-success" style="font-size: 0.85rem;"></i>
                                                </div>
                                                <span><?php echo e($job->location); ?></span>
                                            </div>
                                            <div class="d-flex align-items-center text-muted" style="font-size: 0.9rem;">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(23, 162, 184, 0.1);">
                                                    <i class="fas fa-chart-line text-info" style="font-size: 0.85rem;"></i>
                                                </div>
                                                <span><?php echo e($job->experience_level); ?></span>
                                            </div>
                                            <div class="d-flex align-items-center text-muted" style="font-size: 0.9rem;">
                                                  <span class="badge bg-gradient px-3 py-2" style="background: linear-gradient(135deg, #344e41, #588157); font-size: 0.8rem;">
                                                <i class="fas fa-briefcase me-1"></i><?php echo e($job->job_type ?? 'Full-time'); ?>

                                            </span>
                                            </div>
                                        </div>
                                        
                                       
                                        
                                        <!-- Description -->
                                        <p class="text-muted mb-4" style="line-height: 1.8; font-size: 0.95rem;">
                                            <?php echo e(\Illuminate\Support\Str::limit(strip_tags($job->description), 200)); ?>

                                        </p>
                                        
                                        <!-- Skills Tags -->
                                        <div class="mb-0">
                                            <?php
                                                $reqKeywords = ['PHP', 'Laravel', 'React', 'Node.js', 'JavaScript', 'Python', 'SEO', 'Marketing', 'Design', 'Figma', 'UI/UX', 'AWS', 'Docker', 'Angular'];
                                                $requirements = strip_tags($job->requirements ?? '');
                                                $found = 0;
                                            ?>
                                            
                                        </div>
                                    </div>
                                    
                                    <!-- Right Content - Action Buttons -->
                                    <div class="col-lg-4">
                                        <div class="d-grid gap-3 h-100 justify-content-center">
                                            <a href="<?php echo e(route('apply-job-form', $job->id)); ?>" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #344e41, #588157); border: none; padding: 0.85rem 1.5rem; font-weight: 600; font-size: 1rem; transition: all 0.3s ease;">
                                                <i class="fas fa-paper-plane me-2"></i>Apply Now
                                            </a>
                                            <a href="<?php echo e(route('job-details', $job->slug)); ?>" class="btn btn-outline-secondary btn-lg" style="padding: 0.85rem 1.5rem; font-weight: 600; font-size: 1rem; border-width: 2px; transition: all 0.3s ease;">
                                                <i class="fas fa-eye me-2"></i>View Details
                                            </a>
                                            
                                            <?php if($job->deadline): ?>
                                                <div class="text-center mt-3">
                                                    <small class="text-muted" style="font-size: 0.85rem;">
                                                        <i class="fas fa-hourglass-half me-1"></i>Deadline: <?php echo e($job->deadline->diffForHumans()); ?>

                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hover Effect Overlay -->
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="box-shadow: 0 0 0 rgba(0,0,0,0); transition: box-shadow 0.4s ease; pointer-events: none;" onmouseenter="this.style.boxShadow='0 20px 40px rgba(52, 78, 65, 0.15)'" onmouseleave="this.style.boxShadow='0 0 0 rgba(0,0,0,0)'"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-folder-open display-1 text-muted mb-4"></i>
                <h3 class="mb-3">No Openings Available</h3>
                <p class="lead text-muted">Currently there are no job openings. Please check back later.</p>
                <a href="<?php echo e(route('submit-resume')); ?>" class="vs-btn mt-3">
                    Submit Your Resume <i class="fas fa-upload ms-2"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>







<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    h2 {
        font-size: 30px
    }
/* Modern Job Card Styles */
.job-card-modern {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(52, 78, 65, 0.1);
}

.job-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(52, 78, 65, 0.15) !important;
    border-color: rgba(52, 78, 65, 0.3);
}

.job-card-modern .btn-primary {
    background: linear-gradient(135deg, #344e41, #588157);
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.job-card-modern .btn-primary:hover {
    background: linear-gradient(135deg, #2a3f35, #4a6b4a);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(52, 78, 65, 0.3);
}

.job-card-modern .btn-outline-secondary {
    border-width: 2px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.job-card-modern .btn-outline-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
}

.job-card-modern a.text-dark {
    transition: color 0.3s ease;
}

.job-card-modern a.text-dark:hover {
    color: #344e41 !important;
}

/* Badge Styles */
.badge.bg-gradient {
    background: linear-gradient(135deg, #344e41, #588157);
    font-weight: 600;
}

/* Skills Badge */
.badge.rounded-pill {
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.badge.rounded-pill:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, rgba(52, 78, 65, 0.15), rgba(88, 129, 87, 0.15)) !important;
}

/* Icon Circle Background */
.rounded-circle {
    transition: all 0.3s ease;
}

.job-card-modern .rounded-circle:hover {
    background: rgba(52, 78, 65, 0.15) !important;
    transform: scale(1.1);
}

/* Timeline Styles - Horizontal */
.timeline-horizontal {
    padding: 10px
}

.timeline-step {
    transition: all 0.4s ease;
    z-index: 2;
}

.timeline-step:hover .step-circle {
    transform: scale(1.15) rotate(5deg);
    box-shadow: 0 12px 35px rgba(52, 78, 65, 0.3) !important;
}

.timeline-step:hover .step-number {
    transform: translate(-50%, -5px) scale(1.1);
}

.step-circle {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    z-index: 2;
}

.step-number {
    transition: all 0.3s ease;
    top: 0;
    left: 50%;
    z-index: 3;
}

/* Responsive Timeline Adjustments */
@media (max-width: 991px) {
    .timeline-horizontal .position-absolute.top-50 {
        display: none;
    }
    
    .col-lg {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 767px) {
    .timeline-horizontal .position-absolute.top-50 {
        display: none !important;
    }
    
    .col-lg {
        flex: 0 0 50%;
        max-width: 50%;
    }
    
    .step-circle {
        width: 70px !important;
        height: 70px !important;
    }
    
    .step-number {
        width: 30px !important;
        height: 30px !important;
        font-size: 0.85rem !important;
    }
    
    .timeline-step h5 {
        font-size: 0.95rem !important;
    }
    
    .timeline-step p {
        font-size: 0.8rem !important;
    }
}

@media (max-width: 575px) {
    .col-lg {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .step-circle {
        width: 65px !important;
        height: 65px !important;
    }
    
    .step-number {
        width: 28px !important;
        height: 28px !important;
        font-size: 0.8rem !important;
    }
    
    .timeline-step h5 {
        font-size: 0.9rem !important;
    }
    
    .timeline-step p {
        font-size: 0.75rem !important;
    }
}

/* Legacy card styles */
.job-card {
    transition: all 0.3s ease;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
}

.transition-card {
    transition: all 0.3s ease;
}

.transition-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
}

.hover-border-primary:hover {
    border-color: #0d6efd !important;
}

.hover-shadow:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/current-openings.blade.php ENDPATH**/ ?>