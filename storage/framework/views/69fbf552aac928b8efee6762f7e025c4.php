

<?php $__env->startSection('title', $job->title . ' | SpiTech'); ?>
<?php $__env->startSection('description', Str::limit($job->description, 160)); ?>
<?php $__env->startSection('keywords', $job->title . ', Job Opening, Career Opportunity, ' . $job->department . ' Jobs'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'job-details';
    $breadcrumbData = ['job_title' => $job->title];
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!--==============================
    Job Details Section
============================== -->
<section class="space-top space-bottom">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-5">
                        <!-- Job Header -->
                        <div class="mb-4 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                                <div>
                                    <h1 style="font-size: 25px" class="h2 mb-2"><?php echo e($job->title); ?></h1>
                                </div>
                             
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-building text-primary me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Department</small>
                                            <strong><?php echo e($job->department); ?></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Location</small>
                                            <strong><?php echo e($job->location); ?></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-chart-line text-success me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Experience</small>
                                            <strong><?php echo e($job->experience_level); ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div class="mb-4 pb-3 border-bottom">
                            <h3 class="h4 mb-3"><i class="fas fa-align-left text-primary me-2"></i>Job Description</h3>
                            <div class="text-muted">
                                <?php echo nl2br(e($job->description)); ?>

                            </div>
                        </div>

                        <!-- Key Responsibilities -->
                        <div class="mb-4 pb-3 border-bottom">
                            <h3 class="h4 mb-3"><i class="fas fa-tasks text-primary me-2"></i>Key Responsibilities</h3>
                            <div class="text-muted">
                                <?php echo nl2br(e($job->responsibilities)); ?>

                            </div>
                        </div>

                        <!-- Required Skills -->
                        <div class="mb-4 pb-3 border-bottom">
                            <h3 class="h4 mb-3"><i class="fas fa-star text-primary me-2"></i>Requirements</h3>
                            <div class="text-muted">
                                <?php echo nl2br(e($job->requirements)); ?>

                            </div>
                        </div>

                        <?php if($job->benefits): ?>
                        <div class="mb-4">
                            <h3 class="h4 mb-3"><i class="fas fa-gift text-primary me-2"></i>Benefits & Perks</h3>
                            <div class="text-muted">
                                <?php echo nl2br(e($job->benefits)); ?>

                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

               
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Apply Now Card -->
                <div class="card border-0 shadow mb-4 sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3">Interested in this position?</h4>
                        <p class="text-muted mb-4">Join our team and make a difference!</p>

                        <a href="<?php echo e(route('apply-job-form', $job->id)); ?>" class="btn btn-primary w-100 mb-3 py-3">
                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                        </a>

                        <hr>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2"><i class="fas fa-share-alt me-2"></i>Share this job:</small>
                            <div class="d-flex gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(route('job-details', $job->slug))); ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(route('job-details', $job->slug))); ?>&text=<?php echo e(urlencode($job->title)); ?>" 
                                   target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo e(urlencode(route('job-details', $job->slug))); ?>&title=<?php echo e(urlencode($job->title)); ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="whatsapp://send?text=<?php echo e(urlencode($job->title . ' - ' . route('job-details', $job->slug))); ?>" 
                                   class="btn btn-outline-success btn-sm">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2"><i class="fas fa-clock me-2"></i>Posted:</small>
                            <span><?php echo e($job->created_at->diffForHumans()); ?></span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-2"><i class="fas fa-calendar-times me-2"></i>Deadline:</small>
                            <span class="text-danger fw-bold"><?php echo e($job->deadline->format('M d, Y')); ?></span>
                        </div>

                        <div class="alert alert-warning mb-0">
                            <small>
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Note:</strong> Only shortlisted candidates will be contacted for further rounds.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Other Openings -->
                <div class="card border-0 shadow">
                    <div class="card-header bg-white border-bottom p-3">
                        <h5 style="font-size: 14px" class="mb-0">Other Openings in <?php echo e($job->department); ?></h5>
                    </div>
                    <div class="card-body p-3">
                        <?php
                            $relatedJobs = \App\Models\Job::active()
                                ->where('department', $job->department)
                                ->where('id', '!=', $job->id)
                                ->limit(3)
                                ->get();
                        ?>

                        <?php if($relatedJobs->count() > 0): ?>
                            <?php $__currentLoopData = $relatedJobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedJob): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('job-details', $relatedJob->slug)); ?>" 
                                   class="list-group-item list-group-item-action p-3 border-bottom">
                                    <h6 style="font-size: 14px" class="mb-1"><?php echo e($relatedJob->title); ?></h6>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i><?php echo e($relatedJob->location); ?>

                                    </small>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="p-3 text-center text-muted">
                                <small>No other openings in this department</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <a href="<?php echo e(route('current-openings')); ?>" class="btn btn-outline-primary btn-sm w-100">
                            View All Openings <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    h1, h2, h3 {
        font-size: 20px;
    }
    .sticky-top {
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: #344e41;
        border-color: #344e41;
    }

    .btn-primary:hover {
        background-color: #2d4238;
        border-color: #2d4238;
    }

    .card-text {
        line-height: 1.8;
    }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/job-details.blade.php ENDPATH**/ ?>