

<?php $__env->startSection('title', 'Our Services - SpiTech Web Services'); ?>

<?php $__env->startSection('description', 'Explore our comprehensive range of IT services including Web Development, App Development, Digital Marketing, SEO Services, and Enterprise Solutions.'); ?>

<?php $__env->startSection('content'); ?>

<!--==============================
    Page Header
==============================-->
<section class="vs-page-header position-relative" style="background: url('<?php echo e(asset('assets/img/bg/page-header-bg.jpg')); ?>') center/cover no-repeat;">
    <div class="vs-page-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(14, 53, 86, 0.85);"></div>
    <div class="container position-relative z-index1">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="vs-page-content py-5">
                    <h1 class="vs-page-title text-white mb-3" style="font-size: 3rem; font-weight: 700;">Our Services</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Services</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!--==============================
    Services Section
==============================-->
<section class="vs-service-wrapper space-top space-md-bottom">
    <div class="container">
       

        <?php if($services->count() > 0): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="service-card h-100" style="background: #fff; border-radius: 20px; padding: 35px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #f0f0f0;">
                    <div class="service-icon mb-4" style="width: 80px; height: 80px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                        <?php if($service->icon): ?>
                            <i class="<?php echo e($service->icon); ?>" style="font-size: 2rem; color: #fff;"></i>
                        <?php else: ?>
                            <i class="fa-solid fa-cogs" style="font-size: 2rem; color: #fff;"></i>
                        <?php endif; ?>
                    </div>
                    <h3 class="service-title h4 mb-3" style="font-weight: 600; color: #0e3556;">
                        <a href="<?php echo e(route('service-details', $service->slug)); ?>" style="color: inherit; text-decoration: none;"><?php echo e($service->name); ?></a>
                    </h3>
                    <p class="service-text mb-4" style="color: #666; line-height: 1.7;">
                        <?php echo e(Str::limit(strip_tags($service->short_description ?? $service->description), 120)); ?>

                    </p>
                    <a href="<?php echo e(route('service-details', $service->slug)); ?>" class="service-link" style="display: inline-flex; align-items: center; gap: 8px; color: #0e3556; font-weight: 600; text-decoration: none;">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="no-services-found" style="padding: 60px 20px; background: #f8f9fa; border-radius: 20px;">
                    <i class="fa-solid fa-briefcase" style="font-size: 4rem; color: #dee2e6; margin-bottom: 20px;"></i>
                    <h3 style="color: #6c757d; margin-bottom: 10px;">No Services Found</h3>
                    <p style="color: #adb5bd;">Services will be added soon. Please check back later.</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!--==============================
    CTA Section
==============================-->
<section class="vs-cta-wrapper" style="background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="cta-content text-center text-lg-start">
                    <h2 class="cta-title text-white mb-3" style="font-size: 2.5rem; font-weight: 700;">Ready to Transform Your Business?</h2>
                    <p class="cta-text text-white-50 mb-0" style="font-size: 1.1rem;">Let's discuss how our services can help you achieve your business goals.</p>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <a href="<?php echo e(route('contact')); ?>" class="vs-btn style2" style="background: #fff; color: #0e3556; padding: 15px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 10px;">
                    Get in Touch <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!--==============================
    Why Choose Us Section
==============================-->
<section class="vs-features-wrapper space">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-xl-8 col-lg-9">
                <div class="title-area">
                    <span class="sec-subtitle justify-content-center"><img src="<?php echo e(asset('assets/img/shapes/left-title-shape.svg')); ?>" alt="shape">Why Choose Us<img src="<?php echo e(asset('assets/img/shapes/right-title-shape.svg')); ?>" alt="shape"></span>
                    <h2 class="sec-title text-title">Why Businesses <span class="text-secondary">Trust Us</span></h2>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4" style="background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fa-solid fa-award" style="font-size: 1.8rem; color: #fff;"></i>
                    </div>
                    <h4 class="feature-title h5 mb-2" style="color: #0e3556; font-weight: 600;">Expert Team</h4>
                    <p class="feature-text mb-0" style="color: #666; font-size: 0.95rem;">Skilled professionals with years of industry experience</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4" style="background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fa-solid fa-clock" style="font-size: 1.8rem; color: #fff;"></i>
                    </div>
                    <h4 class="feature-title h5 mb-2" style="color: #0e3556; font-weight: 600;">On-Time Delivery</h4>
                    <p class="feature-text mb-0" style="color: #666; font-size: 0.95rem;">We respect deadlines and deliver projects on time</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4" style="background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fa-solid fa-headset" style="font-size: 1.8rem; color: #fff;"></i>
                    </div>
                    <h4 class="feature-title h5 mb-2" style="color: #0e3556; font-weight: 600;">24/7 Support</h4>
                    <p class="feature-text mb-0" style="color: #666; font-size: 0.95rem;">Round-the-clock support for all your queries</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4" style="background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fa-solid fa-shield-halved" style="font-size: 1.8rem; color: #fff;"></i>
                    </div>
                    <h4 class="feature-title h5 mb-2" style="color: #0e3556; font-weight: 600;">Quality Assured</h4>
                    <p class="feature-text mb-0" style="color: #666; font-size: 0.95rem;">Rigorous testing ensures top-notch quality</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.15) !important;
    }
    
    .service-link:hover {
        gap: 15px !important;
    }
    
    .service-link i {
        transition: all 0.3s ease;
    }
    
    .vs-page-header {
        padding: 120px 0 80px;
    }
    
    .space-top {
        padding-top: 100px;
    }
    
    .space-md-bottom {
        padding-bottom: 100px;
    }
    
    .space {
        padding: 100px 0;
    }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/frontend/pages/services.blade.php ENDPATH**/ ?>